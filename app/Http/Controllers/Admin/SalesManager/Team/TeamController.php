<?php

namespace App\Http\Controllers\Admin\SalesManager\Team;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\Admin;
use App\Models\Lead;
use App\Models\CallRecord;
use App\Models\CallReview;
use App\Models\LeadSource;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index(Request $request)
{
    // 1️⃣ جلب الـ UUID للمستخدم الحالي مباشرة من Guard
    $currentAdminUuid = Auth::guard('admin')->id(); // ✅ يعود بـ uuid مباشرة
    
    // 2️⃣ جلب الأقسام التي يترأسها هذا الـ Admin (عبر عمود head_id في departments)
    $managedDepartmentIds = DB::table('departments')
        ->where('head_id', $currentAdminUuid)
        ->whereNull('deleted_at') // ✅ دعم Soft Deletes إذا موجود
        ->pluck('id'); // ✅ نأخذ الأيدز فقط للاستخدام في الاستعلام التالي
    
    // إذا لم يكن يدير أي قسم → نرجع بيانات فارغة
    if ($managedDepartmentIds->isEmpty()) {
        $salseteam = collect();
        $teamStats = $this->getEmptyTeamStats();
        
        return view('Admin.AdminControl.SalesManager.Team.index', 
            compact('salseteam', 'teamStats'));
    }
    
    // 3️⃣ جلب أعضاء فريق المبيعات من الأقسام المُدارة
    $staffMembers = Staff::whereIn('department_id', $managedDepartmentIds)
        ->where('has_system_access', true)              // ✅ لديه صلاحية دخول النظام
        ->whereHas('adminAccount', function($query) {
            $query->where('is_active', true)            // ✅ حسابه نشط
                  ->whereHas('roles', function($q) {
                      $q->where('slug', 'sales_agent'); // ✅ لديه دور sales_agent
                  });
        })
        ->with(['adminAccount' => function($query) {
            // 📊 إحصائيات المكالمات
            $query->withCount(['callRecords as today_calls' => function($q) {
                $q->whereDate('created_at', today());
            }])
            ->withCount('callRecords as total_calls')
            ->withCount(['callRecords as completed_calls' => function($q) {
                $q->where('status', 'completed');
            }])
            // 📊 إحصائيات التقييمات
            ->withAvg('callReviews', 'quality_score')
            ->withCount('callReviews as total_reviews');
        }])
        ->get();
    
    // 4️⃣ تحويل النتيجة لجمع الـ Admin Accounts فقط (لأننا نعرض بيانات الوكيل)
    $salseteam = $staffMembers->map(fn($staff) => $staff->adminAccount)
        ->filter() // إزالة أي null
        ->values()
        // ✅ استبعاد المدير الحالي من القائمة (لا يظهر ضمن فريقه)
        ->reject(fn($admin) => $admin->uuid === $currentAdminUuid);
    
    // 5️⃣ إضافة إحصائيات الليدات لكل وكيل
    $salseteam = $salseteam->map(function($agent) {
        $agent->total_leads = Lead::where('assigned_to', $agent->uuid)->count();
        $agent->new_leads = Lead::where('assigned_to', $agent->uuid)
            ->whereIn('status', ['new', 'assigned', 'Un-Assigned'])->count();
        $agent->confirmed_leads = Lead::where('assigned_to', $agent->uuid)
            ->where('status', 'confirmed')->count();
        $agent->interested_leads = Lead::where('assigned_to', $agent->uuid)
            ->where('status', 'interested')->count();
        $agent->rejected_leads = Lead::where('assigned_to', $agent->uuid)
            ->where('status', 'rejected')->count();
        $agent->converted_leads = Lead::where('assigned_to', $agent->uuid)
            ->where('status', 'converted')->count();
        $agent->followup_leads = Lead::where('assigned_to', $agent->uuid)
            ->whereHas('pendingActivities')->count();
        
        $agent->today_calls_count = $agent->today_calls_count ?? 0;
        return $agent;
    });
    
    // 6️⃣ جلب UUIDs الوكلاء للاستعلامات المجمعة
    $teamAgentUuids = $salseteam->pluck('uuid')->toArray();
    
    // 📊 إحصائيات تقييم الجودة - اليوم
    $todayQualityScores = [];
    if (!empty($teamAgentUuids)) {
        $todayQualityScores = CallReview::join('call_records', 'call_reviews.call_record_id', '=', 'call_records.id')
            ->whereIn('call_records.agent_id', $teamAgentUuids)
            ->whereDate('call_records.created_at', today())
            ->select(
                'call_records.agent_id',
                DB::raw('AVG(call_reviews.quality_score) as avg_quality_score'),
                DB::raw('COUNT(*) as review_count'),
                DB::raw('MAX(call_reviews.quality_score) as max_score'),
                DB::raw('MIN(call_reviews.quality_score) as min_score')
            )
            ->groupBy('call_records.agent_id')
            ->get()
            ->keyBy('agent_id');
    }
    
    // 📊 إحصائيات تقييم الجودة - شامل (طوال الفترة)
    $overallQualityScores = [];
    if (!empty($teamAgentUuids)) {
        $overallQualityScores = CallReview::join('call_records', 'call_reviews.call_record_id', '=', 'call_records.id')
            ->whereIn('call_records.agent_id', $teamAgentUuids)
            ->select(
                'call_records.agent_id',
                DB::raw('AVG(call_reviews.quality_score) as overall_avg_quality_score'),
                DB::raw('COUNT(*) as overall_review_count'),
                DB::raw('SUM(CASE WHEN call_records.outcome IN ("confirmed", "interested", "vip") THEN 1 ELSE 0 END) as successful_calls'),
                DB::raw('COUNT(call_records.id) as total_calls_reviewed')
            )
            ->groupBy('call_records.agent_id')
            ->get()
            ->keyBy('agent_id');
    }
    
    // 7️⃣ دمج الإحصائيات مع كل وكيل
    $salseteam = $salseteam->map(function($agent) use ($todayQualityScores, $overallQualityScores) {
        // --- إحصائيات اليوم ---
        $todayData = $todayQualityScores->get($agent->uuid);
        $agent->today_avg_quality_score = $todayData ? round($todayData->avg_quality_score, 1) : 0;
        $agent->today_review_count = $todayData ? $todayData->review_count : 0;
        $agent->today_max_score = $todayData ? $todayData->max_score : 0;
        $agent->today_min_score = $todayData ? $todayData->min_score : 0;
        $agent->today_performance_level = $this->getPerformanceLevel($agent->today_avg_quality_score);
        $agent->today_performance_color = $this->getPerformanceColor($agent->today_avg_quality_score);
        
        // --- إحصائيات شامل ---
        $overallData = $overallQualityScores->get($agent->uuid);
        $agent->overall_avg_quality_score = $overallData ? round($overallData->overall_avg_quality_score, 1) : 0;
        $agent->overall_review_count = $overallData ? $overallData->overall_review_count : 0;
        $agent->successful_calls = $overallData ? $overallData->successful_calls : 0;
        $agent->total_calls_reviewed = $overallData ? $overallData->total_calls_reviewed : 0;
        $agent->conversion_rate = $agent->total_calls_reviewed > 0 
            ? round(($agent->successful_calls / $agent->total_calls_reviewed) * 100, 1) : 0;
        $agent->overall_performance_level = $this->getPerformanceLevel($agent->overall_avg_quality_score);
        $agent->overall_performance_color = $this->getPerformanceColor($agent->overall_avg_quality_score);
        
        return $agent;
    });
    
    // 8️⃣ حساب إحصائيات الفريق الكلية
    $teamStats = $this->calculateTeamStats($salseteam);
    
    return view('Admin.AdminControl.SalesManager.Team.index', 
        compact('salseteam', 'teamStats'));
}
    // ========== دوال مساعدة ==========
    /**
 * حساب إحصائيات الفريق الكلية
 */
private function calculateTeamStats($salseteam)
{
    return [
        // 📊 إحصائيات الليدات
        'total_leads' => $salseteam->sum('total_leads'),
        'new_leads' => $salseteam->sum('new_leads'),
        'confirmed_leads' => $salseteam->sum('confirmed_leads'),
        'interested_leads' => $salseteam->sum('interested_leads'),
        'rejected_leads' => $salseteam->sum('rejected_leads'),
        'converted_leads' => $salseteam->sum('converted_leads'),
        'followup_leads' => $salseteam->sum('followup_leads'),
        
        // 👥 إحصائيات الوكلاء
        'agents_count' => $salseteam->count(),
        'today_calls' => $salseteam->sum('today_calls_count'),
        'total_calls' => $salseteam->sum('total_calls_count'),
        
        // ⭐ تقييمات اليوم
        'today_avg_quality_score' => round($salseteam->avg('today_avg_quality_score') ?? 0, 1),
        'today_total_reviews' => $salseteam->sum('today_review_count'),
        'today_highest_score' => $salseteam->max('today_max_score') ?? 0,
        'today_lowest_score' => $salseteam->min('today_min_score') ?? 0,
        
        // ⭐ تقييمات شامل
        'overall_avg_quality_score' => round($salseteam->avg('overall_avg_quality_score') ?? 0, 1),
        'overall_total_reviews' => $salseteam->sum('overall_review_count'),
        'overall_highest_score' => $salseteam->max('overall_avg_quality_score') ?? 0,
        'overall_lowest_score' => $salseteam->min('overall_avg_quality_score') ?? 0,
        'total_successful_calls' => $salseteam->sum('successful_calls'),
        'total_conversion_rate' => $salseteam->sum('total_calls_reviewed') > 0
            ? round(($salseteam->sum('successful_calls') / $salseteam->sum('total_calls_reviewed')) * 100, 1) : 0,
    ];
}

/**
 * إرجاع مصفوفة إحصائيات فارغة (عند عدم وجود فريق)
 */
private function getEmptyTeamStats()
{
    return [
        'total_leads' => 0, 'new_leads' => 0, 'confirmed_leads' => 0,
        'interested_leads' => 0, 'rejected_leads' => 0, 'converted_leads' => 0,
        'followup_leads' => 0, 'agents_count' => 0, 'today_calls' => 0,
        'total_calls' => 0, 'today_avg_quality_score' => 0,
        'today_total_reviews' => 0, 'today_highest_score' => 0,
        'today_lowest_score' => 0, 'overall_avg_quality_score' => 0,
        'overall_total_reviews' => 0, 'overall_highest_score' => 0,
        'overall_lowest_score' => 0, 'total_successful_calls' => 0,
        'total_conversion_rate' => 0,
    ];
}
    /**
     * تحديد مستوى الأداء بناءً على التقييم
     */
    private function getPerformanceLevel($score)
    {
        if ($score >= 4.5) return 'excellent';
        if ($score >= 3.5) return 'good';
        if ($score >= 2.5) return 'average';
        if ($score >= 1.5) return 'poor';
        return 'very-poor';
    }

    /**
     * تحديد لون الأداء
     */
    private function getPerformanceColor($score)
    {
        if ($score >= 4.5) return 'success';      // أخضر - ممتاز
        if ($score >= 3.5) return 'info';         // أزرق - جيد
        if ($score >= 2.5) return 'warning';      // أصفر - متوسط
        if ($score >= 1.5) return 'orange';       // برتقالي - ضعيف
        return 'danger';                          // أحمر - سيء جداً
    }

    // ... باقي الكود ...
 
  

/**
 * عرض ملف وكيل مبيعات محدد باستخدام uuid
 */
public function agentProfile($agentUuid)
{
    // ✅ استخدام uuid للبحث (لأنه الـ primary key في نموذج Admin)
    $agent = Admin::with([
        'staffProfile.department',
        'roles',
        'callRecords' => function($query) {
            $query->withCount('reviews');
        },
        'callReviews.reviewer'
    ])->where('uuid', $agentUuid)->firstOrFail();
    
    // التحقق من الصلاحية (يجب أن يكون في نفس القسم)
    $currentUser = Auth::guard('admin')->user();
    $agentDepartmentId = $agent->staffProfile?->department_id;
    $currentUserDepartmentId = $currentUser->staffProfile?->department_id;
     
    
    // إحصائيات الليدات
    $leadStats = [
        'total_leads' => Lead::where('assigned_to', $agentUuid)->count(),
        'new_leads' => Lead::where('assigned_to', $agentUuid)
            ->whereIn('status', ['new', 'assigned', 'Un-Assigned'])
            ->count(),
        'confirmed_leads' => Lead::where('assigned_to', $agentUuid)
            ->where('status', 'confirmed')
            ->count(),
        'interested_leads' => Lead::where('assigned_to', $agentUuid)
            ->where('status', 'interested')
            ->count(),
        'rejected_leads' => Lead::where('assigned_to', $agentUuid)
            ->where('status', 'rejected')
            ->count(),
        'converted_leads' => Lead::where('assigned_to', $agentUuid)
            ->where('status', 'converted')
            ->count(),
        'followup_leads' => Lead::where('assigned_to', $agentUuid)
            ->whereHas('pendingActivities')
            ->count(),
    ];
    
    // إحصائيات المكالمات
    $callStats = [
        'total_calls' => CallRecord::where('agent_id', $agentUuid)->count(),
        'completed_calls' => CallRecord::where('agent_id', $agentUuid)
            ->where('status', 'completed')
            ->count(),
        'today_calls' => CallRecord::where('agent_id', $agentUuid)
            ->whereDate('created_at', today())
            ->count(),
        'missed_calls' => CallRecord::where('agent_id', $agentUuid)
            ->where('status', 'missed')
            ->count(),
    ];
    
    // إحصائيات المراجعات
    $reviewData = CallReview::join('call_records', 'call_reviews.call_record_id', '=', 'call_records.id')
        ->where('call_records.agent_id', $agentUuid)
        ->select(
            DB::raw('AVG(call_reviews.quality_score) as avg_quality_score'),
            DB::raw('COUNT(*) as total_reviews'),
            DB::raw('SUM(CASE WHEN call_records.outcome IN ("confirmed", "interested", "vip") THEN 1 ELSE 0 END) as successful_calls'),
            DB::raw('COUNT(call_records.id) as total_calls_reviewed'),
            DB::raw('MAX(call_reviews.quality_score) as highest_score'),
            DB::raw('MIN(call_reviews.quality_score) as lowest_score')
        )
        ->first();
    
    $conversionRate = $reviewData->total_calls_reviewed > 0 
        ? round(($reviewData->successful_calls / $reviewData->total_calls_reviewed) * 100, 1)
        : 0;
    
    $reviewStats = [
        'avg_quality_score' => round($reviewData->avg_quality_score ?? 0, 1),
        'total_reviews' => $reviewData->total_reviews,
        'successful_calls' => $reviewData->successful_calls,
        'conversion_rate' => $conversionRate,
        'highest_score' => round($reviewData->highest_score ?? 0, 1),
        'lowest_score' => round($reviewData->lowest_score ?? 0, 1),
    ];
    
    // المكالمات الأخيرة (آخر 10)
    $recentCalls = CallRecord::with([
        'lead:id,full_name,phone,status',
        'script:id,title_ar,title_en'
    ])
    ->where('agent_id', $agentUuid)
    ->latest('created_at')
    ->limit(10)
    ->get();
    
    // المراجعات الأخيرة (آخر 5)
    $recentReviews = CallReview::with([
        'callRecord.lead:id,full_name',
        'reviewer:id,name'
    ])
    ->join('call_records', 'call_reviews.call_record_id', '=', 'call_records.id')
    ->where('call_records.agent_id', $agentUuid)
    ->latest('call_reviews.created_at')
    ->limit(5)
    ->get();
    
    // تحديد مستوى الأداء
    $performanceLevel = $this->getPerformanceLevel($reviewStats['avg_quality_score']);
    $performanceColor = $this->getPerformanceColor($reviewStats['avg_quality_score']);
    
    return view('Admin.AdminControl.SalesManager.Team.agent-profile', compact(
        'agent',
        'leadStats',
        'callStats',
        'reviewStats',
        'recentCalls',
        'recentReviews',
        'performanceLevel',
        'performanceColor'
    ));
}

/**
 * عرض مكالمات وكيل مبيعات محدد باستخدام uuid
 */
public function agentCalls($agentUuid)
{
    $agent = Admin::where('uuid', $agentUuid)->firstOrFail();
    
    $calls = CallRecord::with([
        'lead:id,full_name,phone,status',
        'script:id,title_ar,title_en',
        'reviews.reviewer'
    ])
    ->where('agent_id', $agentUuid)
    ->latest('created_at')
    ->paginate(15);
    
    return view('Admin.AdminControl.SalesManager.Team.agent-calls', compact('agent', 'calls'));
}
    /**
     * عرض الليدات الخاصة بوكيل معين
     */
    public function agentLeads(Request $request, $agentId)
    {
        // جلب الوكيل مع التحقق من وجوده
        $agent = Admin::where('uuid', $agentId)->firstOrFail();
        // استعلام الليدات المخصصة لهذا الوكيل
        $query = Lead::with(['leadSource', 'preferredCourse', 'assignee'])
            ->active()
            ->where('assigned_to', $agentId)
            ->orderBy('created_at', 'desc');

        // تصفية حسب المصدر
        if ($request->filled('source')) {
            $query->where('lead_source_id', $request->source);
        }

        // تصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // بحث
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // حساب الإحصائيات حسب الحالة
        $statusCounts = (clone $query)
            ->select('status', \DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats = [
            'confirmed'  => $statusCounts['confirmed'] ?? 0,
            'interested' => $statusCounts['interested'] ?? 0,
            'vip'        => $statusCounts['vip'] ?? 0,
            'maybe'      => $statusCounts['maybe'] ?? 0,
            'rejected'   => $statusCounts['rejected'] ?? 0,
            'no_answer'  => $statusCounts['no_answer'] ?? 0,
            'contacted'  => $statusCounts['contacted'] ?? 0,
            'converted'  => $statusCounts['converted'] ?? 0,
        ];

        // Pagination
        $leads = $query->paginate(15);

        // جلب المصادر للقائمة المنسدلة
        $leadSources = LeadSource::active()->get();

        // جلب جميع الحالات الممكنة
        $leadStatuses = [
            'new' => __('New'),
            'assigned' => __('Assigned'),
            'contacted' => __('Contacted'),
            'confirmed' => __('Confirmed'),
            'interested' => __('Interested'),
            'maybe' => __('Maybe'),
            'rejected' => __('Rejected'),
            'no_answer' => __('No Answer'),
            'vip' => __('VIP'),
            'converted' => __('Converted'),
        ];

        return view('Admin.AdminControl.SalesManager.Team.agent-leads', compact(
            'agent',
            'leads',
            'leadSources',
            'leadStatuses',
            'stats'
        ));
    }

    /**
     * إعادة تعيين السكريبت القادم لليد
     */
    public function resetNextScript(Request $request, $leadId)
    {
        $lead = Lead::findOrFail($leadId);
        
        // إلغاء السكريبت الحالي
        $lead->scriptHistory()
            ->where('status', 'assigned')
            ->update(['status' => 'overridden', 'skipped_at' => now()]);

        return back()->with('success', __('SalesManager.ScriptResetSuccessfully'));
    }

    /**
     * تحديث حالة الليد
     */
    public function updateLeadStatus(Request $request, $leadId)
    {
        $request->validate([
            'status' => 'required|string|in:new,assigned,contacted,confirmed,interested,maybe,rejected,no_answer,vip,converted',
        ]);

        $lead = Lead::findOrFail($leadId);
        $lead->update(['status' => $request->status]);

        return back()->with('success', __('SalesManager.LeadStatusUpdated'));
    }
}
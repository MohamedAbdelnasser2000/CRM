<?php

namespace App\Http\Controllers\Admin\SalesManager\CallReview;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallRecord;
use App\Models\CallReview;
use App\Models\CallQualityMetric;
use App\Models\CallScript;
use App\Models\Admin;
use App\Models\Lead;
use App\Models\LeadScriptHistory;
use App\Services\CallReviewService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CallReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.permission:manage_Call_Reviews');
    }

    /**
     * عرض قائمة المكالمات غير المراجعة
     */
    public function index(Request $request)
    {
        $query = CallRecord::with([
            'lead:id,full_name,email,phone', 
            'agent:id,uuid,name', 
            'script:id,title_ar,title_en',
            'review'
        ])
        ->doesntHave('review')
        ->when($request->filled('agent'), function ($q) use ($request) {
            $q->where('agent_id', $request->agent);
        })
        ->when($request->filled('date_from'), function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->date_to);
        })
        ->when($request->filled('outcome'), function ($q) use ($request) {
            $q->where('outcome', $request->outcome);
        });

        $callRecords = $query->latest()->paginate(15);

        $agents = Admin::whereHas('callRecords')->get();
        
        // إحصائيات
        $stats = [
            'pending_reviews' => CallRecord::doesntHave('review')->count(),
            'total_reviews' => CallReview::count(),
            'avg_quality_score' => CallReview::avg('quality_score') ?? 0,
        ];

        return view('Admin.AdminControl.SalesManager.call-reviews.index', compact('callRecords', 'agents', 'stats'));
    }

    /**
     * حفظ مراجعة المكالمة
     */
    public function store(Request $request, CallRecord $callRecord, CallReviewService $service)
    {
        //dd($request->all());
        $validated = $request->validate([
            'quality_score' => 'required|numeric|min:0|max:5',
            'feedback' => 'required|string|max:2000',
            'recommendations' => 'required|string|max:2000',
            'next_script_id' => 'nullable|uuid|exists:call_scripts,id',
            'next_script_notes' => 'nullable|string|max:1000',
            'greeting_score' => 'nullable|integer|min:1|max:5',
            'product_knowledge_score' => 'nullable|integer|min:1|max:5',
            'communication_score' => 'nullable|integer|min:1|max:5',
            'objection_handling_score' => 'nullable|integer|min:1|max:5',
            'closing_score' => 'nullable|integer|min:1|max:5',
            'professionalism_score' => 'nullable|integer|min:1|max:5',
        ]);

        try {
            $service->handle($validated, $callRecord);

            return redirect()
                ->route('sales.manager.call-reviews.index')
                ->with('success', __('تم تقديم مراجعة المكالمة بنجاح. تم إخطار الوكيل.'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            // إذا كانت المكالمة تم مراجعتها بالفعل
            \Log::warning('Call review attempt on already reviewed call', [
                'call_record_id' => $callRecord->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()
                ->route('sales.manager.call-reviews.index')
                ->with('error', __('هذه المكالمة تم مراجعتها بالفعل. لا يمكن إنشاء مراجعة جديدة.'));
            
        } catch (\Throwable $e) {
            \Log::error($e->getMessage(), [
                'call_record_id' => $callRecord->id,
                'user_id' => auth()->id()
            ]);
            
            return back()->with('error', __('حدث خطأ أثناء تقديم المراجعة.'))->withInput();
        }
    }

    /**
     * تحديد المراجعة كـ "تم الحل"
     */
    public function markAsResolved(CallReview $review)
    {
        $review->update(['is_resolved' => true]);
        
        return redirect()->back()->with('success', __('تم وضع المراجعة كـ "تم الحل".'));
    }

    /**
     * عرض تفاصيل مراجعة
     */
    public function show(CallReview $review)
    {
        $review->load([
            'callRecord.lead:id,full_name,email,phone',
            'callRecord.agent:id,uuid,name',
            'callRecord.script:id,title_ar,title_en',
            'reviewer:id,uuid,name',
            'qualityMetrics'
        ]);

        return view('Admin.AdminControl.SalesManager.call-reviews.show', compact('review'));
    }

    /**
     * تحديث مراجعة
     */
    public function update(Request $request, CallReview $review)
    {
        $validator = Validator::make($request->all(), [
            'quality_score' => 'required|numeric|min:0|max:5',
            'feedback' => 'required|string|max:2000',
            'recommendations' => 'required|string|max:2000',
            'is_resolved' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $review->update([
                'quality_score' => $request->quality_score,
                'feedback' => $request->feedback,
                'recommendations' => $request->recommendations,
                'is_resolved' => $request->boolean('is_resolved'),
            ]);

            return back()->with('success', __('تم تحديث المراجعة بنجاح.'));
            
        } catch (\Exception $e) {
            Log::error('Error updating call review: ' . $e->getMessage());
            return back()->with('error', __('حدث خطأ أثناء تحديث المراجعة.'));
        }
    }

    /**
     * عرض تقارير مراجعات المكالمات
     */
    public function reports(Request $request)
    {
        // ========== 1. استعلامات الفلترة ==========
        $query = CallReview::with([
                'callRecord.lead:id,full_name', 
                'callRecord.agent:id,uuid,name,position,avatar', 
                'reviewer:id,uuid,name,avatar'
            ])
            ->when($request->filled('agent'), function ($q) use ($request) {
                $q->whereHas('callRecord', fn($qr) => $qr->where('agent_id', $request->agent));
            })
            ->when($request->filled('reviewer'), function ($q) use ($request) {
                $q->where('reviewer_id', $request->reviewer);
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->when($request->filled('quality_min'), function ($q) use ($request) {
                $q->where('quality_score', '>=', $request->quality_min);
            })
            ->when($request->filled('quality_max'), function ($q) use ($request) {
                $q->where('quality_score', '<=', $request->quality_max);
            })
            ->when($request->filled('quality_range'), function ($q) use ($request) {
                $range = $request->quality_range;
                if($range === 'excellent') {
                    $q->whereBetween('quality_score', [4, 5]);
                } elseif($range === 'good') {
                    $q->whereBetween('quality_score', [3, 3.9]);
                } elseif($range === 'average') {
                    $q->whereBetween('quality_score', [2, 2.9]);
                } elseif($range === 'poor') {
                    $q->whereBetween('quality_score', [0, 1.9]);
                }
            });

        $reviews = $query->latest()->paginate(20);

        // ========== 2. جلب الوكلاء والمراجعين ==========
        $agents = Admin::whereHas('callRecords')
            ->where('position', 'sales_agent')
            ->select('uuid', 'name')
            ->get();
        
        $reviewers = Admin::whereHas('reviewsGiven')
            ->where('position', 'sales_manager')
            ->select('uuid', 'name')
            ->get();

        // ========== 3. الإحصائيات العامة ==========
        $stats = [
            'total_reviews' => $reviews->total(),
            'avg_quality_score' => round($reviews->avg('quality_score') ?? 0, 2),
            'resolved_reviews' => $reviews->where('is_resolved', true)->count(),
            'unresolved_reviews' => $reviews->where('is_resolved', false)->count(),
            'high_quality_reviews' => $reviews->where('quality_score', '>=', 4)->count(),
            'low_quality_reviews' => $reviews->where('quality_score', '<=', 2)->count(),
        ];

        // ========== 4. أداء الوكلاء (مفصل) ==========
        $agentPerformance = Admin::select(
                'admins.uuid', 
                'admins.name', 
                'admins.position',
                'admins.avatar'
            )
            ->join('call_records', 'admins.uuid', '=', 'call_records.agent_id')
            ->join('call_reviews', 'call_records.id', '=', 'call_reviews.call_record_id')
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('call_reviews.created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('call_reviews.created_at', '<=', $request->date_to);
            })
            ->selectRaw('COUNT(DISTINCT call_reviews.id) as review_count')
            ->selectRaw('AVG(call_reviews.quality_score) as avg_score')
            ->selectRaw('MIN(call_reviews.quality_score) as min_score')
            ->selectRaw('MAX(call_reviews.quality_score) as max_score')
            ->selectRaw('SUM(CASE WHEN call_reviews.is_resolved = 1 THEN 1 ELSE 0 END) as resolved_count')
            ->selectRaw('SUM(CASE WHEN call_reviews.quality_score >= 4 THEN 1 ELSE 0 END) as excellent_count')
            ->selectRaw('SUM(CASE WHEN call_reviews.quality_score <= 2 THEN 1 ELSE 0 END) as poor_count')
            ->groupBy('admins.uuid', 'admins.name', 'admins.position', 'admins.avatar')
            ->havingRaw('COUNT(call_reviews.id) > 0')
            ->orderBy('avg_score', 'desc')
            ->get()
            ->map(function($agent) {
                $agent->compliance_rate = round(($agent->avg_score / 5) * 100, 2);
                $agent->performance_level = $this->getPerformanceLevel($agent->avg_score);
                $agent->performance_color = $this->getPerformanceColor($agent->avg_score);
                $agent->excellent_percentage = $agent->review_count > 0 
                    ? round(($agent->excellent_count / $agent->review_count) * 100, 1)
                    : 0;
                $agent->poor_percentage = $agent->review_count > 0 
                    ? round(($agent->poor_count / $agent->review_count) * 100, 1)
                    : 0;
                $agent->progress_width = min(100, round(($agent->avg_score / 5) * 100, 2));
                return $agent;
            });

        // ========== 5. بيانات الرسم البياني ==========
        $chartData = [
            // متوسط الدرجات حسب التاريخ (آخر 30 يوم)
            'daily_scores' => [
                'dates' => [],
                'scores' => []
            ],
            
            // توزيع الجودة
            'quality_distribution' => [
                'labels' => ['Excellent (4-5)', 'Good (3-3.9)', 'Average (2-2.9)', 'Poor (0-1.9)'],
                'values' => [0, 0, 0, 0]
            ]
        ];

        // جلب بيانات الاتجاهات
        $trendData = CallReview::selectRaw('DATE(created_at) as date, AVG(quality_score) as avg_score')
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->limit(30)
            ->get();

        if($trendData->count() > 0) {
            $chartData['daily_scores']['dates'] = $trendData->pluck('date')->map(function($date) {
                return \Carbon\Carbon::parse($date)->format('M d');
            })->toArray();
            
            $chartData['daily_scores']['scores'] = $trendData->pluck('avg_score')->map(function($score) {
                return round($score, 2);
            })->toArray();
        }

        // جلب بيانات التوزيع
        $baseQuery = CallReview::when($request->filled('date_from'), function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->date_to);
        });

        $chartData['quality_distribution']['values'] = [
            $baseQuery->clone()->whereBetween('quality_score', [4, 5])->count(),
            $baseQuery->clone()->whereBetween('quality_score', [3, 3.9])->count(),
            $baseQuery->clone()->whereBetween('quality_score', [2, 2.9])->count(),
            $baseQuery->clone()->whereBetween('quality_score', [0, 1.9])->count(),
        ];

        // ========== 6. أفضل وأسوأ الوكلاء ==========
        $topPerformers = $agentPerformance
            ->filter(fn ($agent) => $agent->avg_score > 4)
            ->take(5);

        $bottomPerformers = $agentPerformance
            ->filter(fn ($agent) => $agent->avg_score < 3)
            ->take(5);

        return view('Admin.AdminControl.SalesManager.call-reviews.reports', compact(
            'reviews', 
            'agents', 
            'reviewers', 
            'stats', 
            'agentPerformance', 
            'chartData',
            'topPerformers',
            'bottomPerformers'
        ));
    }

    /**
     * عرض صفحة مراجعة مكالمة محددة
     */
    /**
 * عرض صفحة مراجعة مكالمة محددة
 */
public function review(CallRecord $callRecord)
{
    $currentUser = Auth::guard('admin')->user();
    
    // ✅ التحقق من وجود مراجعة بالفعل
    $review = $callRecord->review;
    
    // إذا كانت المكالمة تم مراجعتها بالفعل، إعادة توجيه
    if ($review) {
        return redirect()
            ->route('sales.manager.call-reviews.show', $review)
            ->with('warning', __('هذه المكالمة تم مراجعتها بالفعل. يمكنك عرض المراجعة أو تحديثها.'));
    }
    
    // تحميل العلاقات
    $callRecord->load([
        'lead:id,full_name,email,phone,source,status,preferred_instance_id',
        'agent:id,uuid,name,avatar',
        'script:id,title_ar,title_en',
        'script.blocks',
        'activities' => function($query) {
            $query->orderBy('created_at', 'desc');
        }
    ]);
    
    // إحصائيات أداء الوكيل
    $agentStats = $this->getAgentPerformanceStats($callRecord->agent_id);
    
    // ============ إضافة السكريبتات المتاحة ============
    $availableScripts = collect();
    $currentAssignedScript = null;
    $scriptHistory = collect();
    
    if ($callRecord->lead && $callRecord->lead->preferred_instance_id) {
        // 1. السكريبتات المتاحة للكورس إنستانس
        $availableScripts = CallScript::whereHas('courseInstances', function($query) use ($callRecord) {
            $query->where('course_instance_id', $callRecord->lead->preferred_instance_id);
        })
        ->where('is_active', true)
        ->with(['blocks' => function($q) {
            $q->orderBy('order');
        }])
        ->get();
        
        // 2. السكريبتات العامة (غير مرتبطة بكورس إنستانس)
        $generalScripts = CallScript::doesntHave('courseInstances')
            ->where('is_active', true)
            ->get();
        
        $availableScripts = $availableScripts->merge($generalScripts);
        
        // 3. السكريبت الحالي المخصص للمكالمة القادمة (من التاريخ)
        $currentAssignedScript = $callRecord->lead->currentAssignedScript;
        
        // 4. تاريخ السكريبتات المستخدمة مع هذا الليد
        $scriptHistory = $callRecord->lead->scriptHistory()
            ->with(['script', 'assignedBy', 'callRecord'])
            ->orderBy('assigned_at', 'desc')
            ->limit(5)
            ->get();
    }
    
    return view('Admin.AdminControl.SalesManager.call-reviews.review', 
        compact(
            'callRecord', 
            'review', 
            'agentStats', 
            'currentUser',
            'availableScripts',
            'currentAssignedScript',
            'scriptHistory'
        ));
}

    // ========== دوال مساعدة ==========

    /**
     * الحصول على إحصائيات أداء الوكيل
     */
    private function getAgentPerformanceStats($agentId)
    {
        $reviews = CallReview::whereHas('callRecord', function($query) use ($agentId) {
            $query->where('agent_id', $agentId);
        })->get();
        
        $totalReviews = $reviews->count();
        
        if($totalReviews === 0) {
            return [
                'avg_score' => 0,
                'total_reviews' => 0,
                'completed_calls' => CallRecord::where('agent_id', $agentId)
                    ->where('status', 'completed')
                    ->count(),
            ];
        }
        
        $avgScore = $reviews->avg('quality_score');
        
        return [
            'avg_score' => round($avgScore, 1),
            'total_reviews' => $totalReviews,
            'completed_calls' => CallRecord::where('agent_id', $agentId)
                ->where('status', 'completed')
                ->count(),
        ];
    }

    /**
     * تحديد مستوى الأداء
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
}
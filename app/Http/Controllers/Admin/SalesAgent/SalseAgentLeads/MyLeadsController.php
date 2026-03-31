<?php

namespace App\Http\Controllers\Admin\SalesAgent\SalseAgentLeads;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\CallRecord;
use Illuminate\Support\Facades\Auth;

class MyLeadsController extends Controller
{
    public function index(Request $request)
    {
        if (!auth('admin')->user()->hasPermission('view_my_leads')) {
            abort(403);
        }

        $currentUserId = auth('admin')->user()->uuid;

        // بناء الاستعلام الأساسي
        $query = Lead::where('assigned_to', $currentUserId)
            ->with(['leadSource', 'preferredCourse'])
            ->with([
                // جلب آخر مكالمة فقط
                'callRecords' => function($q) {
                    $q->select('lead_id', 'created_at', 'next_call_date', 'outcome', 'notes')
                      ->latest('created_at')
                      ->limit(1);
                }
            ]);

        // الفلاتر
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('source') && $request->source !== 'all') {
            $query->where('lead_source_id', $request->source);
        }
        if ($request->filled('course') && $request->course !== 'all') {
            $query->where('preferred_course_id', $request->course);
        }

        // جلب الليدات مع الترتيب حسب الأولوية
        $leads = $query->latest()->paginate(15);
        
        // إضافة الحقول من آخر مكالمة وتحديد الأولوية
        $leads->getCollection()->transform(function ($lead) {
            $lastCall = $lead->callRecords->first();
            
            // تحديد الحالة من آخر مكالمة
            if ($lastCall) {
                $lead->call_status = match($lastCall->outcome) {
                    'enrolled' => 'Subscriber',
                    'interested' => 'Interested',
                    'callback' => 'Callback Requested',
                    'not_interested' => 'Not Interested',
                    default => $lead->status
                };
                $lead->last_contact_date = $lastCall->created_at;
                $lead->next_call_date = $lastCall->next_call_date;
                $lead->last_call_notes = $lastCall->notes;
                $lead->last_call_outcome = $lastCall->outcome;
            } else {
                $lead->call_status = $lead->status;
                $lead->last_contact_date = null;
                $lead->next_call_date = null;
                $lead->last_call_notes = null;
                $lead->last_call_outcome = null;
            }
            
            // تحديد الأولوية للعرض
            $lead->priority = $this->calculatePriority($lead);
            
            return $lead;
        });

        // ترتيب الليدات حسب الأولوية
        $leads->getCollection()->sortByDesc('priority');

        // 🔥 حساب الإحصائيات بناءً على حالة الليد مباشرة
        $stats = $this->calculateStats($currentUserId);

        $leadSources = \App\Models\LeadSource::active()->get();
        $courses = \App\Models\Course::active()->get();

        return view('Admin.AdminControl.SalesAgent.my-leads.index', compact(
            'leads', 'leadSources', 'courses', 'stats'
        ));
    }

    /**
     * حساب الإحصائيات بناءً على حالة الليد مباشرة
     */
    private function calculateStats($agentId)
    {
        // استخدام استعلام واحد للحصول على جميع الإحصائيات
        $statsQuery = Lead::where('assigned_to', $agentId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // إرجاع الإحصائيات مع القيم الافتراضية
        return [
            'confirmed' => $statsQuery['confirmed'] ?? 0,
            'interested' => $statsQuery['interested'] ?? 0,
            'vip' => $statsQuery['vip'] ?? 0,
            'maybe' => $statsQuery['maybe'] ?? 0,
            'rejected' => $statsQuery['rejected'] ?? 0,
            'no_answer' => $statsQuery['no_answer'] ?? 0,
        ];
    }

    /**
     * حساب أولوية الليد لعرضه في الأعلى
     */
    private function calculatePriority($lead)
    {
        $priority = 0;
        
        // 1. المواعيد المتأخرة (أعلى أولوية)
        if ($lead->next_call_date && $lead->next_call_date->isPast()) {
            $priority += 100;
        }
        
        // 2. مواعيد اليوم
        if ($lead->next_call_date && $lead->next_call_date->isToday()) {
            $priority += 80;
        }
        
        // 3. ليادات جديدة (خلال 24 ساعة)
        if ($lead->created_at && $lead->created_at->isToday()) {
            $priority += 60;
        }
        
        // 4. آخر تواصل اليوم
        if ($lead->last_contact_date && $lead->last_contact_date->isToday()) {
            $priority += 40;
        }
        
        // 5. حالة المهتم
        if (in_array($lead->call_status, ['Interested'])) {
            $priority += 20;
        }
        
        // 6. حالة مشترك (أقل أولوية)
        if ($lead->call_status === 'Subscriber') {
            $priority += 5;
        }
        
        return $priority;
    }
}
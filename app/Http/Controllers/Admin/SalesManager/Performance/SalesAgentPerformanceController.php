<?php

namespace App\Http\Controllers\Admin\SalesManager\Performance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesAgentDailyPerformance;
use App\Models\Admin;
use App\Models\CallRecord;
use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalesAgentPerformanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.permission:view_performance_reports');
    }
/**
 * تصدير تقرير الأداء كـ PDF
 */
public function exportPdf(Request $request)
{
    // الحصول على التاريخ من الطلب
    $dateParam = $request->query('date');
    
    if (empty($dateParam) || in_array($dateParam, [':date', 'undefined', 'null'])) {
        $selectedDate = Carbon::today();
    } else {
        try {
            $selectedDate = Carbon::parse($dateParam);
            if ($selectedDate->isFuture()) {
                $selectedDate = Carbon::today();
            }
        } catch (\Exception $e) {
            \Log::warning('Invalid date for PDF export', ['date' => $dateParam]);
            $selectedDate = Carbon::today();
        }
    }
    
    // جلب جميع الوكلاء النشطين (نفس صلاحية dashboard)
    $allAgents = Admin::where('is_active', true)
        ->whereHas('roles.permissions', function($q) {
            $q->where('slug', 'view_my_leads');
        })
        ->get();
    
    // ❌ إزالة ->with('agent') من هنا (نفس منطق dashboard)
    $performances = SalesAgentDailyPerformance::where('performance_date', $selectedDate->format('Y-m-d'))
        ->get() // ← بدون تحميل العلاقة
        ->keyBy('agent_id');
    
    // إنشاء سجلات أداء افتراضية (نفس منطق dashboard)
    $todayPerformance = $allAgents->map(function($agent) use ($performances, $selectedDate) {
        $performance = $performances->get($agent->uuid);
        
        if ($performance) {
            // ✅ تعيين العلاقة يدوياً حتى للسجلات الحقيقية (لضمان التناسق)
            $performance->setRelation('agent', $agent);
            return $performance;
        }
        
        // إنشاء سجل افتراضي
        $fakePerformance = new SalesAgentDailyPerformance([
            'id' => 'temp_' . $agent->uuid,
            'agent_id' => $agent->uuid,
            'performance_date' => $selectedDate->format('Y-m-d'),
            'total_calls' => 0,
            'leads_handled' => 0,
            'qualified_leads' => 0,
            'conversion_rate' => 0,
            'avg_call_duration_seconds' => 0,
            'quality_score' => 0,
            'successful_calls' => 0,
            'missed_calls' => 0,
            'total_contacts' => 0,
            'converted_leads' => 0,
            'revenue_generated' => 0,
            'commission_earned' => 0,
            'customer_satisfaction_score' => null,
            'daily_notes' => null,
            'daily_rank' => null,
            'calls_reviewed' => 0,
        ]);
        
        // ✅ تعيين العلاقة يدوياً للسجلات الافتراضية
        $fakePerformance->setRelation('agent', $agent);
        
        return $fakePerformance;
    })->sortByDesc(function($perf) {
        return $perf->conversion_rate * 1000 + $perf->quality_score;
    })->values();
    
    // إعادة تعيين الترتيب
    $rank = 1;
    $todayPerformance->each(function($perf) use (&$rank) {
        $perf->daily_rank = $rank;
        $rank++;
    });
    
    // إحصائيات عامة (نفس منطق dashboard)
    $stats = [
        'total_calls_today' => $todayPerformance->sum('total_calls'),
        'total_leads_handled' => $todayPerformance->sum('leads_handled'),
        'total_conversions' => $todayPerformance->sum('converted_leads'),
        'avg_conversion_rate' => $todayPerformance->avg('conversion_rate') ?? 0,
        'avg_quality_score' => $todayPerformance->avg('quality_score') ?? 0,
        'total_revenue' => $todayPerformance->sum('revenue_generated') ?? 0,
        'total_commission' => $todayPerformance->sum('commission_earned') ?? 0,
        'avg_call_duration_seconds' => $todayPerformance->avg('avg_call_duration_seconds') ?? 0,
        'avg_customer_satisfaction' => $todayPerformance->avg('customer_satisfaction_score') ?? 0,
        'total_agents' => $allAgents->count(),
        'agents_with_performance' => $todayPerformance->where('total_calls', '>', 0)->count(),
        'agents_without_performance' => $allAgents->count() - $todayPerformance->where('total_calls', '>', 0)->count(),
    ];
    
    // إنشاء الـ PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Admin.AdminControl.SalesManager.Performance.pdf-report', [
        'todayPerformance' => $todayPerformance,
        'stats' => $stats,
        'selectedDate' => $selectedDate
    ]);
    
    $pdf->setPaper('a4', 'landscape');
    $filename = 'sales-agent-performance-' . $selectedDate->format('Y-m-d') . '.pdf';
    
    \Log::info('PDF exported successfully', [
        'date' => $selectedDate->format('Y-m-d'),
        'agents_count' => $allAgents->count(),
        'filename' => $filename
    ]);
    
    return $pdf->download($filename);
}
    /**
     * لوحة تحكم الأداء
     */
    public function dashboard()
    {
        // الحصول على التاريخ المحدد من الـ request أو استخدام اليوم افتراضياً
        $selectedDate = request('date') 
            ? Carbon::parse(request('date')) 
            : Carbon::today();
        
        // التحقق من أن التاريخ ليس في المستقبل
        if ($selectedDate->isFuture()) {
            $selectedDate = Carbon::today();
        }
        
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $currentWeek = $selectedDate->copy()->startOfWeek();
        $currentMonth = $selectedDate->copy()->startOfMonth();
        
        // ✅ جلب جميع الوكلاء النشطين (التصحيح: استخدام العلاقة الصحيحة)
        $allAgents = Admin::
            where('is_active', true)
            ->whereHas('roles.permissions', function($q) {
                $q->where('slug', 'view_my_leads');
            })
            ->get();   
        
        // ✅ جلب أداء الوكلاء للتاريخ المحدد
        $performances = SalesAgentDailyPerformance::where('performance_date', $selectedDate->format('Y-m-d'))
            ->get()
            ->keyBy('agent_id');
        
        // ✅ إنشاء سجلات أداء افتراضية للوكلاء الذين ليس لديهم سجلات
        $todayPerformance = $allAgents->map(function($agent) use ($performances, $selectedDate) {
            $performance = $performances->get($agent->uuid);
            
            if ($performance) {
                return $performance;
            }
            
            // إنشاء سجل افتراضي بقيم 0
            $fakePerformance = new SalesAgentDailyPerformance([
                'id' => 'temp_' . $agent->uuid,
                'agent_id' => $agent->uuid,
                'performance_date' => $selectedDate->format('Y-m-d'),
                'total_calls' => 0,
                'leads_handled' => 0,
                'qualified_leads' => 0,
                'conversion_rate' => 0,
                'avg_call_duration_seconds' => 0,
                'quality_score' => 0,
                'successful_calls' => 0,
                'missed_calls' => 0,
                'total_contacts' => 0,
                'converted_leads' => 0,
                'revenue_generated' => 0,
                'commission_earned' => 0,
                'customer_satisfaction_score' => null,
                'daily_notes' => null,
                'daily_rank' => null,
                'calls_reviewed' => 0,
            ]);
            
            // تعيين العلاقة يدوياً
            $fakePerformance->setRelation('agent', $agent);
            
            return $fakePerformance;
        })->sortByDesc(function($perf) {
            // الفرز حسب التحويل ثم الجودة
            return $perf->conversion_rate * 1000 + $perf->quality_score;
        })->values();
        
        // ✅ إعادة تعيين الترتيب بعد الفرز
        $rank = 1;
        $todayPerformance->each(function($perf) use (&$rank) {
            $perf->daily_rank = $rank;
            $rank++;
        });
        
        // مقارنة مع اليوم السابق للتاريخ المحدد
        $previousDay = $selectedDate->copy()->subDay();
        $yesterdayPerformance = SalesAgentDailyPerformance::where('performance_date', $previousDay->format('Y-m-d'))
            ->get();
        
        // أفضل 5 وكلاء للتاريخ المحدد
        $topAgents = $todayPerformance->take(5);
        
        // إحصائيات عامة للتاريخ المحدد
        $stats = [
            'total_calls_today' => $todayPerformance->sum('total_calls'),
            'total_leads_handled' => $todayPerformance->sum('leads_handled'),
            'total_conversions' => $todayPerformance->sum('converted_leads'),
            'avg_conversion_rate' => $todayPerformance->avg('conversion_rate') ?? 0,
            'avg_quality_score' => $todayPerformance->avg('quality_score') ?? 0,
            'total_revenue' => $todayPerformance->sum('revenue_generated') ?? 0,
            'total_commission' => $todayPerformance->sum('commission_earned') ?? 0,
            'avg_call_duration_seconds' => $todayPerformance->avg('avg_call_duration_seconds') ?? 0,
            'avg_customer_satisfaction' => $todayPerformance->avg('customer_satisfaction_score') ?? 0,
            'total_agents' => $allAgents->count(),
            'agents_with_performance' => $todayPerformance->where('total_calls', '>', 0)->count(),
            'agents_without_performance' => $allAgents->count() - $todayPerformance->where('total_calls', '>', 0)->count(),
        ];
        
        // متوسط الأداء الأسبوعي (أسبوع التاريخ المحدد)
        $weeklyPerformance = SalesAgentDailyPerformance::whereBetween('performance_date', [
            $currentWeek->format('Y-m-d'),
            $selectedDate->format('Y-m-d')
        ])
        ->selectRaw('agent_id, AVG(conversion_rate) as avg_conversion, AVG(quality_score) as avg_quality')
        ->groupBy('agent_id')
        ->get();
        
        // وكلاء لم يسجلوا أداء للتاريخ المحدد (فقط إذا كان التاريخ هو اليوم)
        $inactiveAgents = collect();
        if ($selectedDate->isToday()) {
            $agentsWithPerformance = $todayPerformance->where('total_calls', '>', 0)->pluck('agent_id');
            $inactiveAgents = $allAgents->pluck('uuid')->diff($agentsWithPerformance);
        }
        
        // ✅ اكتشاف طلبات AJAX بشكل مضمون
        $isAjax = request()->has('ajax') && request('ajax') == '1';
        
        if ($isAjax) {
            try {
                // إنشاء الـ HTML
                $html = [
                    'statsCards' => view('Admin.AdminControl.SalesManager.Performance.partials.stats-cards', compact('stats', 'selectedDate'))->render(),
                    'performanceTable' => view('Admin.AdminControl.SalesManager.Performance.partials.performance-table', [
                        'todayPerformance' => $todayPerformance,
                        'selectedDate' => $selectedDate
                    ])->render(),
                    'topAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.top-agents', [
                        'topAgents' => $topAgents,
                        'stats' => $stats,
                        'selectedDate' => $selectedDate
                    ])->render(),
                    'inactiveAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.inactive-agents', [
                        'inactiveAgents' => $inactiveAgents,
                        'selectedDate' => $selectedDate
                    ])->render(),
                ];
                
                \Log::info('AJAX Response Ready', [
                    'htmlKeys' => array_keys($html),
                    'statsCardsLength' => strlen($html['statsCards']),
                ]);
                
                return response()->json([
                    'success' => true,
                    'selectedDate' => $selectedDate->format('Y-m-d'),
                    'selectedDateFormatted' => $selectedDate->format('F d, Y'),
                    'isToday' => $selectedDate->isToday(),
                    'html' => $html
                ]);
            } catch (\Exception $e) {
                \Log::error('Error generating AJAX response', [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
                
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage(),
                    'message' => 'Error generating view'
                ], 500);
            }
        }
        
        // إرجاع الصفحة العادية للطلبات المباشرة
        return view('Admin.AdminControl.SalesManager.Performance.dashboard', compact(
            'todayPerformance',
            'yesterdayPerformance',
            'topAgents',
            'stats',
            'weeklyPerformance',
            'inactiveAgents',
            'selectedDate',
            'today'
        ));
    }

    /**
     * تحميل بيانات الأداء عبر AJAX - مُعدّل لعرض جميع الوكلاء
     */
    public function performanceAjax(Request $request)
    {
        // الحصول على التاريخ المحدد
        $selectedDate = $request->input('date') 
            ? Carbon::parse($request->input('date')) 
            : Carbon::today();
        
        // التحقق من أن التاريخ ليس في المستقبل
        if ($selectedDate->isFuture()) {
            $selectedDate = Carbon::today();
        }
        
        // ✅ جلب جميع الوكلاء النشطين (التصحيح: نفس المنطق)
        $allAgents = Admin::
            where('is_active', true)
            ->whereHas('roles.permissions', function($q) {
                $q->where('slug', 'view_my_leads');
            })
            ->get(); 
        
        // ✅ جلب أداء الوكلاء للتاريخ المحدد
        $performances = SalesAgentDailyPerformance::where('performance_date', $selectedDate->format('Y-m-d'))
            ->get()
            ->keyBy('agent_id');
        
        // ✅ إنشاء سجلات أداء افتراضية للوكلاء الذين ليس لديهم سجلات
        $todayPerformance = $allAgents->map(function($agent) use ($performances, $selectedDate) {
            $performance = $performances->get($agent->uuid);
            
            if ($performance) {
                return $performance;
            }
            
            // إنشاء سجل افتراضي بقيم 0
            $fakePerformance = new SalesAgentDailyPerformance([
                'id' => 'temp_' . $agent->uuid,
                'agent_id' => $agent->uuid,
                'performance_date' => $selectedDate->format('Y-m-d'),
                'total_calls' => 0,
                'leads_handled' => 0,
                'qualified_leads' => 0,
                'conversion_rate' => 0,
                'avg_call_duration_seconds' => 0,
                'quality_score' => 0,
                'successful_calls' => 0,
                'missed_calls' => 0,
                'total_contacts' => 0,
                'converted_leads' => 0,
                'revenue_generated' => 0,
                'commission_earned' => 0,
                'customer_satisfaction_score' => null,
                'daily_notes' => null,
                'daily_rank' => null,
                'calls_reviewed' => 0,
            ]);
            
            // تعيين العلاقة يدوياً
            $fakePerformance->setRelation('agent', $agent);
            
            return $fakePerformance;
        })->sortByDesc(function($perf) {
            // الفرز حسب التحويل ثم الجودة
            return $perf->conversion_rate * 1000 + $perf->quality_score;
        })->values();
        
        // ✅ إعادة تعيين الترتيب بعد الفرز
        $rank = 1;
        $todayPerformance->each(function($perf) use (&$rank) {
            $perf->daily_rank = $rank;
            $rank++;
        });
        
        // أفضل 5 وكلاء
        $topAgents = $todayPerformance->take(5);
        
        // إحصائيات عامة
        $stats = [
            'total_calls_today' => $todayPerformance->sum('total_calls'),
            'total_leads_handled' => $todayPerformance->sum('leads_handled'),
            'total_conversions' => $todayPerformance->sum('converted_leads'),
            'avg_conversion_rate' => $todayPerformance->avg('conversion_rate') ?? 0,
            'avg_quality_score' => $todayPerformance->avg('quality_score') ?? 0,
            'total_revenue' => $todayPerformance->sum('revenue_generated') ?? 0,
            'total_commission' => $todayPerformance->sum('commission_earned') ?? 0,
            'avg_call_duration_seconds' => $todayPerformance->avg('avg_call_duration_seconds') ?? 0,
            'avg_customer_satisfaction' => $todayPerformance->avg('customer_satisfaction_score') ?? 0,
            'total_agents' => $allAgents->count(),
            'agents_with_performance' => $todayPerformance->where('total_calls', '>', 0)->count(),
            'agents_without_performance' => $allAgents->count() - $todayPerformance->where('total_calls', '>', 0)->count(),
        ];
        
        // وكلاء غير نشطين (فقط إذا كان التاريخ هو اليوم)
        $inactiveAgents = collect();
        if ($selectedDate->isToday()) {
            $agentsWithPerformance = $todayPerformance->where('total_calls', '>', 0)->pluck('agent_id');
            $inactiveAgents = $allAgents->pluck('uuid')->diff($agentsWithPerformance);
        }
        
        try {
            // إنشاء الـ HTML
            $html = [
                'statsCards' => view('Admin.AdminControl.SalesManager.Performance.partials.stats-cards', compact('stats', 'selectedDate'))->render(),
                'performanceTable' => view('Admin.AdminControl.SalesManager.Performance.partials.performance-table', [
                    'todayPerformance' => $todayPerformance,
                    'selectedDate' => $selectedDate
                ])->render(),
                'topAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.top-agents', [
                    'topAgents' => $topAgents,
                    'stats' => $stats,
                    'selectedDate' => $selectedDate
                ])->render(),
                'inactiveAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.inactive-agents', [
                    'inactiveAgents' => $inactiveAgents,
                    'selectedDate' => $selectedDate
                ])->render(),
            ];
            
            return response()->json([
                'success' => true,
                'selectedDate' => $selectedDate->format('Y-m-d'),
                'selectedDateFormatted' => $selectedDate->format('F d, Y'),
                'isToday' => $selectedDate->isToday(),
                'html' => $html
            ]);
        } catch (\Exception $e) {
            \Log::error('Error generating AJAX response', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Error generating view'
            ], 500);
        }
    }

    /**
     * حساب نسبة التغير بين قيمتين
     */
    private function calculateChange($current, $previous)
    {
        if ($previous == 0 && $current == 0) {
            return 0;
        }
        
        if ($previous == 0) {
            return 100; // تحسن 100% من الصفر
        }
        
        $change = (($current - $previous) / $previous) * 100;
        return round($change, 2);
    }


    /**
     * تقرير يومي
     */
    public function dailyReport(Request $request)
    {
        $date = $request->input('date', today()->toDateString());
        
        $performances = SalesAgentDailyPerformance::where('performance_date', $date)
            ->orderBy('conversion_rate', 'desc')
            ->get();

        // تحديث الترتيب
        $performances->each(function($performance, $index) {
            $performance->update(['daily_rank' => $index + 1]);
        });

        $summary = [
            'date' => $date,
            'total_agents' => $performances->count(),
            'total_calls' => $performances->sum('total_calls'),
            'total_leads' => $performances->sum('leads_handled'),
            'total_conversions' => $performances->sum('converted_leads'),
            'avg_conversion' => round($performances->avg('conversion_rate') ?? 0, 2),
            'avg_quality' => round($performances->avg('quality_score') ?? 0, 2),
        ];

        return view('Admin.AdminControl.SalesManager.Performance.daily-report', compact('performances', 'summary', 'date'));
    }

    /**
     * تقرير فترة زمنية
     */
    public function periodReport(Request $request)
    {
        $period = $request->input('period', 'week');
        $agentId = $request->input('agent_id');

        $startDate = match($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year' => now()->startOfYear(),
            default => now()->subDays(7),
        };

        $endDate = today();

        $query = SalesAgentDailyPerformance::whereBetween('performance_date', [$startDate, $endDate])
            ->with('agent:id,uuid,name');

        if ($agentId) {
            $query->where('agent_id', $agentId);
        }

        $performances = $query->get();

        $agents = Admin::whereHas('dailyPerformance')->get();

        // حسابات الفترة
        $summary = [
            'period' => $period,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'days' => $performances->count(),
            'total_calls' => $performances->sum('total_calls'),
            'total_leads' => $performances->sum('leads_handled'),
            'total_conversions' => $performances->sum('converted_leads'),
            'avg_conversion' => round($performances->avg('conversion_rate') ?? 0, 2),
            'avg_quality' => round($performances->avg('quality_score') ?? 0, 2),
            'total_revenue' => $performances->sum('revenue_generated'),
        ];

        // أفضل يوم
        $bestDay = $performances->sortByDesc('conversion_rate')->first();
        $worstDay = $performances->sortBy('conversion_rate')->first();

        return view('Admin.AdminControl.SalesManager.Performance.period-report', compact(
            'performances', 'summary', 'agents', 'agentId', 'period'
        ));
    }

    /**
     * مقارنة بين الوكلاء
     */
    public function compare(Request $request)
    {
        $agentIds = $request->input('agents', []);
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', today()->toDateString());

        $comparison = [];

        foreach ($agentIds as $agentId) {
            $agent = Admin::find($agentId);
            if ($agent) {
                $performances = SalesAgentDailyPerformance::where('agent_id', $agentId)
                    ->whereBetween('performance_date', [$startDate, $endDate])
                    ->get();

                if ($performances->count() > 0) {
                    $comparison[] = [
                        'agent' => $agent,
                        'performances' => $performances,
                        'totals' => [
                            'calls' => $performances->sum('total_calls'),
                            'leads' => $performances->sum('leads_handled'),
                            'conversions' => $performances->sum('converted_leads'),
                            'revenue' => $performances->sum('revenue_generated'),
                        ],
                        'averages' => [
                            'conversion' => round($performances->avg('conversion_rate') ?? 0, 2),
                            'quality' => round($performances->avg('quality_score') ?? 0, 2),
                            'call_duration' => round($performances->avg('avg_call_duration_seconds') ?? 0, 2),
                        ],
                    ];
                }
            }
        }

        $allAgents = Admin::
            where('is_active', true)
            ->whereHas('roles.permissions', function($q) {
                $q->where('slug', 'view_my_leads');
            })
            ->get(); 

        return view('Admin.AdminControl.SalesManager.Performance.compare', compact(
            'comparison', 'allAgents', 'startDate', 'endDate'
        ));
    }

    /**
     * تحديث الأداء يدويًا
     */
    public function updateManual(Request $request, SalesAgentDailyPerformance $performance)
    {
        $request->validate([
            'notes' => 'nullable|string',
            'quality_score' => 'nullable|integer|min:0|max:100',
        ]);

        $performance->update([
            'daily_notes' => $request->notes,
            'quality_score' => $request->quality_score ?? $performance->quality_score,
        ]);

        return back()->with('success', __('تم تحديث الأداء بنجاح.'));
    }/**
 * لوحة تحكم الأداء الأسبوعي - بدون صلاحيات
 */
public function weeklyDashboard(Request $request)
{
    // الحصول على تاريخ بداية الأسبوع من الـ request أو استخدام بداية أسبوع اليوم
    $startDateParam = $request->input('start_date');
    
    if ($startDateParam) {
        try {
            $startDate = Carbon::parse($startDateParam)->startOfWeek();
        } catch (\Exception $e) {
            $startDate = Carbon::today()->startOfWeek();
        }
    } else {
        $startDate = Carbon::today()->startOfWeek();
    }
    
    // التحقق من أن التاريخ ليس في المستقبل
    if ($startDate->isFuture()) {
        $startDate = Carbon::today()->startOfWeek();
    }
    
    $endDate = $startDate->copy()->endOfWeek();
    
    // جلب جميع الوكلاء النشطين

        $allAgents = Admin::
            where('is_active', true)
            ->whereHas('roles.permissions', function($q) {
                $q->where('slug', 'view_my_leads');
            })
            ->get();     
    // جلب أداء الوكلاء للفترة الأسبوعية
    $weeklyPerformances = SalesAgentDailyPerformance::whereBetween('performance_date', [
        $startDate->format('Y-m-d'),
        $endDate->format('Y-m-d')
    ])->get()->groupBy('agent_id');
    
    // تجميع الأداء الأسبوعي لكل وكيل
    $weeklyPerformance = $allAgents->map(function($agent) use ($weeklyPerformances, $startDate, $endDate) {
        $agentPerformances = $weeklyPerformances->get($agent->uuid, collect());
        
        if ($agentPerformances->isEmpty()) {
            // إنشاء سجل أسبوعي افتراضي
            $fakeWeekly = new \stdClass();
            $fakeWeekly->agent = $agent;
            $fakeWeekly->agent_id = $agent->uuid;
            $fakeWeekly->start_date = $startDate->format('Y-m-d');
            $fakeWeekly->end_date = $endDate->format('Y-m-d');
            $fakeWeekly->total_calls = 0;
            $fakeWeekly->leads_handled = 0;
            $fakeWeekly->qualified_leads = 0;
            $fakeWeekly->conversion_rate = 0;
            $fakeWeekly->avg_call_duration_seconds = 0;
            $fakeWeekly->quality_score = 0;
            $fakeWeekly->successful_calls = 0;
            $fakeWeekly->missed_calls = 0;
            $fakeWeekly->total_contacts = 0;
            $fakeWeekly->converted_leads = 0;
            $fakeWeekly->revenue_generated = 0;
            $fakeWeekly->commission_earned = 0;
            $fakeWeekly->customer_satisfaction_score = null;
            $fakeWeekly->weekly_rank = null;
            $fakeWeekly->calls_reviewed = 0;
            $fakeWeekly->active_days = 0;
            $fakeWeekly->daily_records_count = 0;
            return $fakeWeekly;
        }
        
        // تجميع القيم الأسبوعية
        $totalCalls = $agentPerformances->sum('total_calls');
        $totalLeads = $agentPerformances->sum('leads_handled');
        $totalConverted = $agentPerformances->sum('converted_leads');
        $totalRevenue = $agentPerformances->sum('revenue_generated') ?? 0;
        $totalCommission = $agentPerformances->sum('commission_earned') ?? 0;
        $totalDuration = $agentPerformances->sum('avg_call_duration_seconds');
        $totalQuality = $agentPerformances->sum('quality_score');
        $totalReviews = $agentPerformances->sum('calls_reviewed');
        $activeDays = $agentPerformances->where('total_calls', '>', 0)->count();
        
        // حساب المتوسطات
        $avgConversion = $totalLeads > 0 ? ($totalConverted / $totalLeads) * 100 : 0;
        $avgQuality = $totalReviews > 0 ? $totalQuality / $totalReviews : 0;
        $avgDuration = $totalCalls > 0 ? $totalDuration / $totalCalls : 0;
        
        $weekly = new \stdClass();
        $weekly->agent = $agent;
        $weekly->agent_id = $agent->uuid;
        $weekly->start_date = $startDate->format('Y-m-d');
        $weekly->end_date = $endDate->format('Y-m-d');
        $weekly->total_calls = $totalCalls;
        $weekly->leads_handled = $totalLeads;
        $weekly->qualified_leads = $agentPerformances->sum('qualified_leads');
        $weekly->conversion_rate = round($avgConversion, 2);
        $weekly->avg_call_duration_seconds = round($avgDuration, 2);
        $weekly->quality_score = round($avgQuality, 2);
        $weekly->successful_calls = $agentPerformances->sum('successful_calls');
        $weekly->missed_calls = $agentPerformances->sum('missed_calls');
        $weekly->total_contacts = $agentPerformances->sum('total_contacts');
        $weekly->converted_leads = $totalConverted;
        $weekly->revenue_generated = $totalRevenue;
        $weekly->commission_earned = $totalCommission;
        $weekly->customer_satisfaction_score = $agentPerformances->avg('customer_satisfaction_score');
        $weekly->weekly_rank = null;
        $weekly->calls_reviewed = $totalReviews;
        $weekly->active_days = $activeDays;
        $weekly->daily_records_count = $agentPerformances->count();
        
        return $weekly;
    })->sortByDesc(function($perf) {
        return ($perf->conversion_rate ?? 0) * 1000 + ($perf->quality_score ?? 0);
    })->values();
    
    // إعادة تعيين الترتيب الأسبوعي
    $rank = 1;
    $weeklyPerformance->each(function($perf) use (&$rank) {
        $perf->weekly_rank = $rank;
        $rank++;
    });
    
    // إحصائيات الأسبوع العامة
    $stats = [
        'total_calls_week' => $weeklyPerformance->sum('total_calls'),
        'total_leads_handled' => $weeklyPerformance->sum('leads_handled'),
        'total_conversions' => $weeklyPerformance->sum('converted_leads'),
        'avg_conversion_rate' => round($weeklyPerformance->avg('conversion_rate') ?? 0, 2),
        'avg_quality_score' => round($weeklyPerformance->avg('quality_score') ?? 0, 2),
        'total_revenue' => $weeklyPerformance->sum('revenue_generated') ?? 0,
        'total_commission' => $weeklyPerformance->sum('commission_earned') ?? 0,
        'avg_call_duration_seconds' => $weeklyPerformance->avg('avg_call_duration_seconds') ?? 0,
        'avg_customer_satisfaction' => $weeklyPerformance->avg('customer_satisfaction_score'),
        'total_agents' => $allAgents->count(),
        'agents_active_this_week' => $weeklyPerformance->where('total_calls', '>', 0)->count(),
        'agents_inactive_this_week' => $allAgents->count() - $weeklyPerformance->where('total_calls', '>', 0)->count(),
        'period_label' => $startDate->format('M d') . ' - ' . $endDate->format('M d, Y'),
    ];
    
    // أفضل 5 وكلاء أسبوعيًا
    $topAgents = $weeklyPerformance->take(5);
    
    // وكلاء غير نشطين هذا الأسبوع
    $inactiveAgents = collect();
    $agentsWithActivity = $weeklyPerformance->where('total_calls', '>', 0)->pluck('agent_id');
    $inactiveAgents = $allAgents->pluck('uuid')->diff($agentsWithActivity);
    
    // إرجاع الـ View
    return view('Admin.AdminControl.SalesManager.Performance.weekly-dashboard', compact(
        'weeklyPerformance',
        'topAgents',
        'stats',
        'inactiveAgents',
        'startDate',
        'endDate',
        'allAgents'
    ));
}
/**
* تحميل بيانات الأداء الأسبوعي عبر AJAX
*/
public function weeklyPerformanceAjax(Request $request)
{
    // الحصول على تاريخ بداية الأسبوع
    $startDateParam = $request->input('start_date');
    if ($startDateParam) {
        try {
            $startDate = Carbon::parse($startDateParam)->startOfWeek();
        } catch (\Exception $e) {
            $startDate = Carbon::today()->startOfWeek();
        }
    } else {
        $startDate = Carbon::today()->startOfWeek();
    }

    // التحقق من أن التاريخ ليس في المستقبل
    if ($startDate->isFuture()) {
        $startDate = Carbon::today()->startOfWeek();
    }

    $endDate = $startDate->copy()->endOfWeek();

    // جلب جميع الوكلاء النشطين
    $allAgents = Admin::where('is_active', true)
        ->whereHas('roles.permissions', function($q) {
            $q->where('slug', 'view_my_leads');
        })
        ->get();

    // جلب أداء الوكلاء للفترة الأسبوعية
    $weeklyPerformances = SalesAgentDailyPerformance::whereBetween('performance_date', [
        $startDate->format('Y-m-d'),
        $endDate->format('Y-m-d')
    ])->get()->groupBy('agent_id');

    // تجميع الأداء الأسبوعي لكل وكيل
    $weeklyPerformance = $allAgents->map(function($agent) use ($weeklyPerformances, $startDate, $endDate) {
        $agentPerformances = $weeklyPerformances->get($agent->uuid, collect());
        
        if ($agentPerformances->isEmpty()) {
            // إنشاء سجل أسبوعي افتراضي
            $fakeWeekly = new \stdClass();
            $fakeWeekly->agent = $agent;
            $fakeWeekly->agent_id = $agent->uuid;
            $fakeWeekly->start_date = $startDate->format('Y-m-d');
            $fakeWeekly->end_date = $endDate->format('Y-m-d');
            $fakeWeekly->total_calls = 0;
            $fakeWeekly->leads_handled = 0;
            $fakeWeekly->qualified_leads = 0;
            $fakeWeekly->conversion_rate = 0;
            $fakeWeekly->avg_call_duration_seconds = 0;
            $fakeWeekly->quality_score = 0;
            $fakeWeekly->successful_calls = 0;
            $fakeWeekly->missed_calls = 0;
            $fakeWeekly->total_contacts = 0;
            $fakeWeekly->converted_leads = 0;
            $fakeWeekly->revenue_generated = 0;
            $fakeWeekly->commission_earned = 0;
            $fakeWeekly->customer_satisfaction_score = null;
            $fakeWeekly->weekly_rank = null;
            $fakeWeekly->calls_reviewed = 0;
            $fakeWeekly->active_days = 0;
            $fakeWeekly->daily_records_count = 0;
            return $fakeWeekly;
        }

        // تجميع القيم الأسبوعية
        $totalCalls = $agentPerformances->sum('total_calls');
        $totalLeads = $agentPerformances->sum('leads_handled');
        $totalConverted = $agentPerformances->sum('converted_leads');
        $totalRevenue = $agentPerformances->sum('revenue_generated') ?? 0;
        $totalCommission = $agentPerformances->sum('commission_earned') ?? 0;
        $totalDuration = $agentPerformances->sum('avg_call_duration_seconds');
        $totalQuality = $agentPerformances->sum('quality_score');
        $totalReviews = $agentPerformances->sum('calls_reviewed');
        $activeDays = $agentPerformances->where('total_calls', '>', 0)->count();

        // حساب المتوسطات
        $avgConversion = $totalLeads > 0 ? ($totalConverted / $totalLeads) * 100 : 0;
        $avgQuality = $totalReviews > 0 ? $totalQuality / $totalReviews : 0;
        $avgDuration = $totalCalls > 0 ? $totalDuration / $totalCalls : 0;

        $weekly = new \stdClass();
        $weekly->agent = $agent;
        $weekly->agent_id = $agent->uuid;
        $weekly->start_date = $startDate->format('Y-m-d');
        $weekly->end_date = $endDate->format('Y-m-d');
        $weekly->total_calls = $totalCalls;
        $weekly->leads_handled = $totalLeads;
        $weekly->qualified_leads = $agentPerformances->sum('qualified_leads');
        $weekly->conversion_rate = round($avgConversion, 2);
        $weekly->avg_call_duration_seconds = round($avgDuration, 2);
        $weekly->quality_score = round($avgQuality, 2);
        $weekly->successful_calls = $agentPerformances->sum('successful_calls');
        $weekly->missed_calls = $agentPerformances->sum('missed_calls');
        $weekly->total_contacts = $agentPerformances->sum('total_contacts');
        $weekly->converted_leads = $totalConverted;
        $weekly->revenue_generated = $totalRevenue;
        $weekly->commission_earned = $totalCommission;
        $weekly->customer_satisfaction_score = $agentPerformances->avg('customer_satisfaction_score');
        $weekly->weekly_rank = null;
        $weekly->calls_reviewed = $totalReviews;
        $weekly->active_days = $activeDays;
        $weekly->daily_records_count = $agentPerformances->count();
        return $weekly;
    })->sortByDesc(function($perf) {
        return ($perf->conversion_rate ?? 0) * 1000 + ($perf->quality_score ?? 0);
    })->values();

    // إعادة تعيين الترتيب الأسبوعي
    $rank = 1;
    $weeklyPerformance->each(function($perf) use (&$rank) {
        $perf->weekly_rank = $rank;
        $rank++;
    });

    // إحصائيات الأسبوع العامة
    $stats = [
        'total_calls_week' => $weeklyPerformance->sum('total_calls'),
        'total_leads_handled' => $weeklyPerformance->sum('leads_handled'),
        'total_conversions' => $weeklyPerformance->sum('converted_leads'),
        'avg_conversion_rate' => round($weeklyPerformance->avg('conversion_rate') ?? 0, 2),
        'avg_quality_score' => round($weeklyPerformance->avg('quality_score') ?? 0, 2),
        'total_revenue' => $weeklyPerformance->sum('revenue_generated') ?? 0,
        'total_commission' => $weeklyPerformance->sum('commission_earned') ?? 0,
        'avg_call_duration_seconds' => $weeklyPerformance->avg('avg_call_duration_seconds') ?? 0,
        'avg_customer_satisfaction' => $weeklyPerformance->avg('customer_satisfaction_score'),
        'total_agents' => $allAgents->count(),
        'agents_active_this_week' => $weeklyPerformance->where('total_calls', '>', 0)->count(),
        'agents_inactive_this_week' => $allAgents->count() - $weeklyPerformance->where('total_calls', '>', 0)->count(),
        'period_label' => $startDate->format('M d') . ' - ' . $endDate->format('M d, Y'),
    ];

    // أفضل 5 وكلاء أسبوعيًا
    $topAgents = $weeklyPerformance->take(5);

    // وكلاء غير نشطين هذا الأسبوع
    $inactiveAgents = collect();
    $agentsWithActivity = $weeklyPerformance->where('total_calls', '>', 0)->pluck('agent_id');
    $inactiveAgents = $allAgents->pluck('uuid')->diff($agentsWithActivity);

    try {
        // إنشاء الـ HTML
        $html = [
            'statsCards' => view('Admin.AdminControl.SalesManager.Performance.partials.weekly-stats-cards', 
                compact('stats', 'startDate', 'endDate'))->render(),
            'performanceTable' => view('Admin.AdminControl.SalesManager.Performance.partials.weekly-performance-table', 
                compact('weeklyPerformance', 'startDate', 'endDate'))->render(),
            'topAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.weekly-top-agents', 
                compact('topAgents', 'stats', 'startDate', 'endDate'))->render(),
            'inactiveAgentsList' => view('Admin.AdminControl.SalesManager.Performance.partials.weekly-inactive-agents', 
                compact('inactiveAgents', 'startDate', 'endDate'))->render(),
        ];

        return response()->json([
            'success' => true,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'period_formatted' => $stats['period_label'],
            'html' => $html
        ]);
    } catch (\Exception $e) {
        \Log::error('Error generating Weekly AJAX response', [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'message' => 'Error generating view'
        ], 500);
    }
}

/**
* تصدير التقرير الأسبوعي كـ PDF
*/
public function exportWeeklyPdf(Request $request)
{
    // الحصول على التاريخ من الطلب
    $startDateParam = $request->query('start_date');
    
    if (empty($startDateParam) || in_array($startDateParam, [':date', 'undefined', 'null'])) {
        $startDate = Carbon::today()->startOfWeek();
    } else {
        try {
            $startDate = Carbon::parse($startDateParam)->startOfWeek();
            if ($startDate->isFuture()) {
                $startDate = Carbon::today()->startOfWeek();
            }
        } catch (\Exception $e) {
            \Log::warning('Invalid date for Weekly PDF export', ['date' => $startDateParam]);
            $startDate = Carbon::today()->startOfWeek();
        }
    }

    $endDate = $startDate->copy()->endOfWeek();

    // جلب جميع الوكلاء النشطين
    $allAgents = Admin::where('is_active', true)
        ->whereHas('roles.permissions', function($q) {
            $q->where('slug', 'view_my_leads');
        })
        ->get();

    // جلب أداء الوكلاء للفترة الأسبوعية
    $weeklyPerformances = SalesAgentDailyPerformance::whereBetween('performance_date', [
        $startDate->format('Y-m-d'),
        $endDate->format('Y-m-d')
    ])->get()->groupBy('agent_id');

    // تجميع الأداء الأسبوعي (نفس منطق weeklyPerformanceAjax)
    $weeklyPerformance = $allAgents->map(function($agent) use ($weeklyPerformances, $startDate, $endDate) {
        $agentPerformances = $weeklyPerformances->get($agent->uuid, collect());
        
        if ($agentPerformances->isEmpty()) {
            $fakeWeekly = new \stdClass();
            $fakeWeekly->agent = $agent;
            $fakeWeekly->agent_id = $agent->uuid;
            $fakeWeekly->start_date = $startDate->format('Y-m-d');
            $fakeWeekly->end_date = $endDate->format('Y-m-d');
            $fakeWeekly->total_calls = 0;
            $fakeWeekly->leads_handled = 0;
            $fakeWeekly->qualified_leads = 0;
            $fakeWeekly->conversion_rate = 0;
            $fakeWeekly->avg_call_duration_seconds = 0;
            $fakeWeekly->quality_score = 0;
            $fakeWeekly->successful_calls = 0;
            $fakeWeekly->missed_calls = 0;
            $fakeWeekly->total_contacts = 0;
            $fakeWeekly->converted_leads = 0;
            $fakeWeekly->revenue_generated = 0;
            $fakeWeekly->commission_earned = 0;
            $fakeWeekly->customer_satisfaction_score = null;
            $fakeWeekly->weekly_rank = null;
            $fakeWeekly->calls_reviewed = 0;
            $fakeWeekly->active_days = 0;
            $fakeWeekly->daily_records_count = 0;
            return $fakeWeekly;
        }

        $totalCalls = $agentPerformances->sum('total_calls');
        $totalLeads = $agentPerformances->sum('leads_handled');
        $totalConverted = $agentPerformances->sum('converted_leads');
        $totalRevenue = $agentPerformances->sum('revenue_generated') ?? 0;
        $totalCommission = $agentPerformances->sum('commission_earned') ?? 0;
        $totalDuration = $agentPerformances->sum('avg_call_duration_seconds');
        $totalQuality = $agentPerformances->sum('quality_score');
        $totalReviews = $agentPerformances->sum('calls_reviewed');
        $activeDays = $agentPerformances->where('total_calls', '>', 0)->count();

        $avgConversion = $totalLeads > 0 ? ($totalConverted / $totalLeads) * 100 : 0;
        $avgQuality = $totalReviews > 0 ? $totalQuality / $totalReviews : 0;
        $avgDuration = $totalCalls > 0 ? $totalDuration / $totalCalls : 0;

        $weekly = new \stdClass();
        $weekly->agent = $agent;
        $weekly->agent_id = $agent->uuid;
        $weekly->start_date = $startDate->format('Y-m-d');
        $weekly->end_date = $endDate->format('Y-m-d');
        $weekly->total_calls = $totalCalls;
        $weekly->leads_handled = $totalLeads;
        $weekly->qualified_leads = $agentPerformances->sum('qualified_leads');
        $weekly->conversion_rate = round($avgConversion, 2);
        $weekly->avg_call_duration_seconds = round($avgDuration, 2);
        $weekly->quality_score = round($avgQuality, 2);
        $weekly->successful_calls = $agentPerformances->sum('successful_calls');
        $weekly->missed_calls = $agentPerformances->sum('missed_calls');
        $weekly->total_contacts = $agentPerformances->sum('total_contacts');
        $weekly->converted_leads = $totalConverted;
        $weekly->revenue_generated = $totalRevenue;
        $weekly->commission_earned = $totalCommission;
        $weekly->customer_satisfaction_score = $agentPerformances->avg('customer_satisfaction_score');
        $weekly->weekly_rank = null;
        $weekly->calls_reviewed = $totalReviews;
        $weekly->active_days = $activeDays;
        $weekly->daily_records_count = $agentPerformances->count();
        return $weekly;
    })->sortByDesc(function($perf) {
        return ($perf->conversion_rate ?? 0) * 1000 + ($perf->quality_score ?? 0);
    })->values();

    // إعادة تعيين الترتيب
    $rank = 1;
    $weeklyPerformance->each(function($perf) use (&$rank) {
        $perf->weekly_rank = $rank;
        $rank++;
    });

    // إحصائيات
    $stats = [
        'total_calls_week' => $weeklyPerformance->sum('total_calls'),
        'total_leads_handled' => $weeklyPerformance->sum('leads_handled'),
        'total_conversions' => $weeklyPerformance->sum('converted_leads'),
        'avg_conversion_rate' => round($weeklyPerformance->avg('conversion_rate') ?? 0, 2),
        'avg_quality_score' => round($weeklyPerformance->avg('quality_score') ?? 0, 2),
        'total_revenue' => $weeklyPerformance->sum('revenue_generated') ?? 0,
        'total_commission' => $weeklyPerformance->sum('commission_earned') ?? 0,
        'total_agents' => $allAgents->count(),
        'agents_active_this_week' => $weeklyPerformance->where('total_calls', '>', 0)->count(),
        'period_label' => $startDate->format('M d') . ' - ' . $endDate->format('M d, Y'),
    ];

    // إنشاء الـ PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Admin.AdminControl.SalesManager.Performance.pdf-weekly-report', [
        'weeklyPerformance' => $weeklyPerformance,
        'stats' => $stats,
        'startDate' => $startDate,
        'endDate' => $endDate
    ]);
    
    $pdf->setPaper('a4', 'landscape');
    $filename = 'weekly-sales-agent-performance-' . $startDate->format('Y-m-d') . '.pdf';
    
    \Log::info('Weekly PDF exported successfully', [
        'start_date' => $startDate->format('Y-m-d'),
        'end_date' => $endDate->format('Y-m-d'),
        'agents_count' => $allAgents->count(),
        'filename' => $filename
    ]);
    
    return $pdf->download($filename);
}
}
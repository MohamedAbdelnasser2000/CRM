<?php

namespace App\Http\Controllers\Admin\SalesManager\CallScript;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallScriptUsage;
use App\Models\CallScript;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CallScriptUsageController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.permission:view_call_scripts');
    }

    /**
     * تسجيل استخدام سكريبت
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'call_script_id' => 'required|exists:call_scripts,id',
            'lead_id' => 'required|exists:leads,id',
            'course_instance_id' => 'required|exists:course_instances,id',
            'blocks_used_ids' => 'nullable|array',
            'blocks_used_ids.*' => 'uuid',
            'script_followed' => 'nullable|boolean',
            'script_effectiveness' => 'nullable|integer|min:1|max:5',
            'script_feedback' => 'nullable|string',
            'duration_seconds' => 'nullable|integer|min:0',
            'outcome' => 'nullable|string',
            'quality_score' => 'nullable|numeric|min:0|max:5',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        try {
            $usage = CallScriptUsage::create([
                'call_script_id' => $request->call_script_id,
                'lead_id' => $request->lead_id,
                'course_instance_id' => $request->course_instance_id,
                'used_by' => Auth::guard('admin')->user()->uuid,
                'blocks_used_count' => $request->blocks_used_ids ? count($request->blocks_used_ids) : 0,
                'blocks_used_ids' => $request->blocks_used_ids,
                'script_followed' => $request->boolean('script_followed'),
                'script_effectiveness' => $request->script_effectiveness,
                'script_feedback' => $request->script_feedback,
                'used_at' => now(),
                'duration_seconds' => $request->duration_seconds,
                'outcome' => $request->outcome,
                'quality_score' => $request->quality_score,
                'notes' => $request->notes,
            ]);

            // تحديث عدد الاستخدامات في القالب
            $script = CallScript::find($request->call_script_id);
            $script?->templates()->increment('usage_count');

            return response()->json([
                'success' => true,
                'message' => __('تم تسجيل استخدام السكريبت بنجاح.'),
                'usage' => $usage
            ]);

        } catch (\Exception $e) {
            Log::error('Error recording script usage: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('حدث خطأ أثناء تسجيل الاستخدام.')
            ], 500);
        }
    }

    /**
     * عرض تقرير الاستخدام
     */
    public function report(Request $request)
    {
        $query = CallScriptUsage::with([
            'script:id,title_ar,title_en',
            'usedBy:id,uuid,name',
            'lead:id,full_name',
            'courseInstance.course:id,title_ar,title_en'
        ])
        ->when($request->filled('script'), function ($q) use ($request) {
            $q->where('call_script_id', $request->script);
        })
        ->when($request->filled('agent'), function ($q) use ($request) {
            $q->where('used_by', $request->agent);
        })
        ->when($request->filled('date_from'), function ($q) use ($request) {
            $q->whereDate('used_at', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function ($q) use ($request) {
            $q->whereDate('used_at', '<=', $request->date_to);
        })
        ->when($request->filled('outcome'), function ($q) use ($request) {
            $q->where('outcome', $request->outcome);
        });

        $usages = $query->latest()->paginate(20);

        $scripts = CallScript::active()->get();
        $agents = Admin::whereHas('callScriptUsages')->get();

        // إحصائيات
        $stats = [
            'total_usages' => CallScriptUsage::count(),
            'avg_effectiveness' => round(CallScriptUsage::avg('script_effectiveness') ?? 0, 2),
            'avg_quality' => round(CallScriptUsage::avg('quality_score') ?? 0, 2),
            'conversion_rate' => CallScriptUsage::where('outcome', 'enrolled')->count() / 
                max(CallScriptUsage::count(), 1) * 100,
        ];

        // أفضل السكريبتات
        $topScripts = CallScript::select('call_scripts.id', 'call_scripts.title_ar', 'call_scripts.title_en')
            ->join('call_script_usages', 'call_scripts.id', '=', 'call_script_usages.call_script_id')
            ->selectRaw('COUNT(call_script_usages.id) as usage_count')
            ->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness')
            ->selectRaw('AVG(call_script_usages.quality_score) as avg_quality')
            ->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "enrolled" THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as conversion_rate')
            ->groupBy('call_scripts.id', 'call_scripts.title_ar', 'call_scripts.title_en')
            ->orderBy('avg_quality', 'desc')
            ->limit(5)
            ->get();

        // بيانات الرسم البياني
        $chartData = [
            'dates' => CallScriptUsage::selectRaw('DATE(used_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(30)
                ->pluck('date')
                ->map(fn($date) => \Carbon\Carbon::parse($date)->format('M d')),
                
            'usages' => CallScriptUsage::selectRaw('DATE(used_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(30)
                ->pluck('count'),
        ];

        return view('Admin.AdminControl.SalesManager.call-scripts.usage-report-global', compact(
            'usages', 'scripts', 'agents', 'stats', 'topScripts', 'chartData'
        ));
    }

    /**
     * عرض تفاصيل استخدام
     */
    public function show(CallScriptUsage $usage)
    {
        $usage->load([
            'script:id,title_ar,title_en,description_ar,description_en',
            'usedBy:id,uuid,name',
            'lead:id,full_name,email,phone',
            'courseInstance.course:id,title_ar,title_en',
            'blocksUsed'
        ]);

        return view('Admin.AdminControl.SalesManager.call-scripts.usage-show', compact('usage'));
    }

    /**
     * تحديث استخدام
     */
    public function update(Request $request, CallScriptUsage $usage)
    {
        $validator = Validator::make($request->all(), [
            'script_effectiveness' => 'nullable|integer|min:1|max:5',
            'script_feedback' => 'nullable|string',
            'quality_score' => 'nullable|numeric|min:0|max:5',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $usage->update($request->only([
                'script_effectiveness',
                'script_feedback',
                'quality_score',
                'notes',
            ]));

            return back()->with('success', __('تم تحديث الاستخدام بنجاح.'));
            
        } catch (\Exception $e) {
            Log::error('Error updating script usage: ' . $e->getMessage());
            return back()->with('error', __('حدث خطأ أثناء التحديث.'));
        }
    }
}
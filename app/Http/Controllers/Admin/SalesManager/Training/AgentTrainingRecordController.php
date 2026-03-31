<?php

namespace App\Http\Controllers\Admin\SalesManager\Training;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgentTrainingRecord;
use App\Models\Admin;
use App\Models\CallRecord;
use App\Models\CallScript;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AgentTrainingRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.permission:manage_training');
    }

    /**
     * عرض جميع سجلات التدريب
     */
    public function index(Request $request)
    {
        $query = AgentTrainingRecord::with(['agent:id,uuid,name', 'trainer:id,uuid,name', 'script:id,title_ar,title_en'])
            ->when($request->filled('agent'), function ($q) use ($request) {
                $q->where('agent_id', $request->agent);
            })
            ->when($request->filled('trainer'), function ($q) use ($request) {
                $q->where('trainer_id', $request->trainer);
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->where('training_type', $request->type);
            })
            ->when($request->filled('completed'), function ($q) use ($request) {
                $q->where('completed', $request->boolean('completed'));
            });

        $records = $query->latest()->paginate(20);

        $agents = Admin::whereHas('trainingRecords')->get();
        $trainers = Admin::whereHas('trainingRecordsAsTrainer')->get();

        // إحصائيات
        $stats = [
            'total_records' => AgentTrainingRecord::count(),
            'completed_records' => AgentTrainingRecord::where('completed', true)->count(),
            'incomplete_records' => AgentTrainingRecord::where('completed', false)->count(),
            'avg_improvement' => round(AgentTrainingRecord::avg('improvement_percentage') ?? 0, 2),
        ];

        return view('Admin.AdminControl.SalesManager.training.index', compact('records', 'agents', 'trainers', 'stats'));
    }

    /**
     * عرض نموذج إنشاء تدريب جديد
     */
    public function create()
    {
        $agents = Admin::whereHas('roles.permissions', fn($q) => $q->where('slug', 'view_my_leads'))
            ->get();
        
        $trainers = Admin::whereHas('roles.permissions', fn($q) => $q->where('slug', 'manage_training'))
            ->get();
        
        $scripts = CallScript::active()->get();
        $callRecords = CallRecord::latest()->limit(50)->get();

        return view('Admin.AdminControl.SalesManager.training.create', compact('agents', 'trainers', 'scripts', 'callRecords'));
    }

    /**
     * تخزين سجل تدريب جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'agent_id' => 'required|exists:admins,uuid',
            'trainer_id' => 'nullable|exists:admins,uuid',
            'training_type' => 'required|string|in:script_training,call_coaching,objection_handling',
            'call_script_id' => 'nullable|exists:call_scripts,id',
            'call_record_id' => 'nullable|exists:call_records,id',
            'training_notes' => 'nullable|string',
            'pre_training_score' => 'nullable|numeric|min:0|max:5',
            'post_training_score' => 'nullable|numeric|min:0|max:5',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $record = AgentTrainingRecord::create([
                'agent_id' => $request->agent_id,
                'trainer_id' => $request->trainer_id ?: Auth::guard('admin')->user()->uuid,
                'training_type' => $request->training_type,
                'call_script_id' => $request->call_script_id,
                'call_record_id' => $request->call_record_id,
                'training_notes' => $request->training_notes,
                'pre_training_score' => $request->pre_training_score,
                'post_training_score' => $request->post_training_score,
                'completed' => false,
            ]);

            // حساب نسبة التحسن إذا تم تقديم الدرجتين
            if ($request->pre_training_score && $request->post_training_score) {
                $record->calculateImprovement();
                $record->update(['completed' => true, 'completed_at' => now()]);
            }

            return redirect()->route('sales.manager.training.index')
                ->with('success', __('تم إنشاء سجل التدريب بنجاح.'));

        } catch (\Exception $e) {
            Log::error('Error creating training record: ' . $e->getMessage());
            return back()->with('error', __('حدث خطأ أثناء إنشاء السجل.'))->withInput();
        }
    }

    /**
     * عرض تفاصيل التدريب
     */
    public function show(AgentTrainingRecord $record)
    {
        $record->load([
            'agent:id,uuid,name',
            'trainer:id,uuid,name',
            'script:id,title_ar,title_en',
            'callRecord:id,notes,outcome'
        ]);

        return view('Admin.AdminControl.SalesManager.training.show', compact('record'));
    }

    /**
     * عرض نموذج تعديل
     */
    public function edit(AgentTrainingRecord $record)
    {
        $agents = Admin::whereHas('roles.permissions', fn($q) => $q->where('slug', 'view_my_leads'))
            ->get();
        
        $trainers = Admin::whereHas('roles.permissions', fn($q) => $q->where('slug', 'manage_training'))
            ->get();
        
        $scripts = CallScript::active()->get();
        $callRecords = CallRecord::latest()->limit(50)->get();

        return view('Admin.AdminControl.SalesManager.training.edit', compact('record', 'agents', 'trainers', 'scripts', 'callRecords'));
    }

    /**
     * تحديث سجل التدريب
     */
    public function update(Request $request, AgentTrainingRecord $record)
    {
        $validator = Validator::make($request->all(), [
            'agent_id' => 'required|exists:admins,uuid',
            'trainer_id' => 'nullable|exists:admins,uuid',
            'training_type' => 'required|string|in:script_training,call_coaching,objection_handling',
            'call_script_id' => 'nullable|exists:call_scripts,id',
            'call_record_id' => 'nullable|exists:call_records,id',
            'training_notes' => 'nullable|string',
            'pre_training_score' => 'nullable|numeric|min:0|max:5',
            'post_training_score' => 'nullable|numeric|min:0|max:5',
            'completed' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $record->update([
                'agent_id' => $request->agent_id,
                'trainer_id' => $request->trainer_id,
                'training_type' => $request->training_type,
                'call_script_id' => $request->call_script_id,
                'call_record_id' => $request->call_record_id,
                'training_notes' => $request->training_notes,
                'pre_training_score' => $request->pre_training_score,
                'post_training_score' => $request->post_training_score,
                'completed' => $request->boolean('completed'),
                'completed_at' => $request->boolean('completed') ? now() : null,
            ]);

            // إعادة حساب التحسن
            if ($request->pre_training_score && $request->post_training_score) {
                $record->calculateImprovement();
            }

            return redirect()->route('sales.manager.training.index')
                ->with('success', __('تم تحديث سجل التدريب بنجاح.'));

        } catch (\Exception $e) {
            Log::error('Error updating training record: ' . $e->getMessage());
            return back()->with('error', __('حدث خطأ أثناء التحديث.'))->withInput();
        }
    }

    /**
     * حذف سجل التدريب
     */
    public function destroy(AgentTrainingRecord $record)
    {
        try {
            $record->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error deleting training record: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * تقرير التدريب
     */
    public function report(Request $request)
    {
        $query = AgentTrainingRecord::with(['agent:id,uuid,name', 'trainer:id,uuid,name'])
            ->when($request->filled('agent'), function ($q) use ($request) {
                $q->where('agent_id', $request->agent);
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            });

        $records = $query->latest()->paginate(20);

        $agents = Admin::whereHas('trainingRecords')->get();

        // إحصائيات
        $stats = [
            'total_training' => AgentTrainingRecord::count(),
            'completed_training' => AgentTrainingRecord::where('completed', true)->count(),
            'avg_improvement' => round(AgentTrainingRecord::avg('improvement_percentage') ?? 0, 2),
            'significant_improvement' => AgentTrainingRecord::where('improvement_percentage', '>=', 25)->count(),
        ];

        // أفضل التدريبات
        $topTraining = AgentTrainingRecord::with(['agent:id,uuid,name'])
            ->where('completed', true)
            ->whereNotNull('improvement_percentage')
            ->orderBy('improvement_percentage', 'desc')
            ->limit(5)
            ->get();

        // بيانات الرسم البياني
        $chartData = [
            'agents' => AgentTrainingRecord::selectRaw('agent_id, COUNT(*) as count')
                ->groupBy('agent_id')
                ->limit(10)
                ->pluck('count'),
                
            'improvements' => AgentTrainingRecord::where('completed', true)
                ->whereNotNull('improvement_percentage')
                ->selectRaw('DATE(created_at) as date, AVG(improvement_percentage) as avg_improvement')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(30)
                ->pluck('avg_improvement')
                ->map(fn($val) => round($val, 2)),
        ];

        return view('Admin.AdminControl.SalesManager.training.report', compact('records', 'agents', 'stats', 'topTraining', 'chartData'));
    }
}
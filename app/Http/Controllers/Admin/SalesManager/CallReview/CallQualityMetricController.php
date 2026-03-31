<?php

namespace App\Http\Controllers\Admin\SalesManager\CallReview;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallQualityMetric;
use App\Models\CallReview;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CallQualityMetricController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.permission:review_calls');
    }

    /**
     * عرض تفاصيل مقاييس الجودة
     */
    public function show(CallReview $review)
    {
        $metric = $review->qualityMetrics;
        
        if (!$metric) {
            abort(404, __('لم يتم العثور على مقاييس الجودة.'));
        }

        // حساب نقاط القوة والتحسين
        $strengths = [];
        $improvements = [];
        
        $scores = [
            'greeting' => $metric->greeting_score,
            'product_knowledge' => $metric->product_knowledge_score,
            'communication' => $metric->communication_score,
            'objection_handling' => $metric->objection_handling_score,
            'closing' => $metric->closing_score,
            'professionalism' => $metric->professionalism_score,
        ];

        foreach ($scores as $key => $score) {
            if ($score >= 4) {
                $strengths[] = $this->getLabel($key);
            } elseif ($score <= 2) {
                $improvements[] = $this->getLabel($key);
            }
        }

        return view('Admin.AdminControl.SalesManager.call-reviews.metrics-show', compact(
            'metric', 'review', 'strengths', 'improvements'
        ));
    }

    /**
     * تحديث مقاييس الجودة
     */
    public function update(Request $request, CallQualityMetric $metric)
    {
        $validator = Validator::make($request->all(), [
            'greeting_score' => 'nullable|integer|min:1|max:5',
            'product_knowledge_score' => 'nullable|integer|min:1|max:5',
            'communication_score' => 'nullable|integer|min:1|max:5',
            'objection_handling_score' => 'nullable|integer|min:1|max:5',
            'closing_score' => 'nullable|integer|min:1|max:5',
            'professionalism_score' => 'nullable|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $metric->update($request->only([
                'greeting_score', 'product_knowledge_score', 'communication_score',
                'objection_handling_score', 'closing_score', 'professionalism_score',
                'greeting_feedback', 'product_knowledge_feedback', 'communication_feedback',
                'objection_handling_feedback', 'closing_feedback', 'professionalism_feedback',
            ]));

            // إعادة حساب الدرجات
            $metric->calculateScores();

            return back()->with('success', __('تم تحديث مقاييس الجودة بنجاح.'));
            
        } catch (\Exception $e) {
            Log::error('Error updating quality metrics: ' . $e->getMessage());
            return back()->with('error', __('حدث خطأ أثناء تحديث المقاييس.'));
        }
    }

    /**
     * حذف مقاييس الجودة
     */
    public function destroy(CallQualityMetric $metric)
    {
        try {
            $metric->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error deleting quality metrics: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * تقرير مقاييس الجودة
     */
    public function report(Request $request)
    {
        $query = CallQualityMetric::with('callReview.callRecord.agent:id,uuid,name')
            ->when($request->filled('agent'), function ($q) use ($request) {
                $q->whereHas('callReview.callRecord', fn($qr) => $qr->where('agent_id', $request->agent));
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereHas('callReview', fn($qr) => $qr->whereDate('created_at', '>=', $request->date_from));
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereHas('callReview', fn($qr) => $qr->whereDate('created_at', '<=', $request->date_to));
            });

        $metrics = $query->latest()->paginate(20);

        $agents = \App\Models\Admin::whereHas('callRecords.reviews.qualityMetrics')->get();

        // إحصائيات عامة
        $stats = [
            'total_metrics' => CallQualityMetric::count(),
            'avg_greeting' => round(CallQualityMetric::avg('greeting_score') ?? 0, 2),
            'avg_product_knowledge' => round(CallQualityMetric::avg('product_knowledge_score') ?? 0, 2),
            'avg_communication' => round(CallQualityMetric::avg('communication_score') ?? 0, 2),
            'avg_objection_handling' => round(CallQualityMetric::avg('objection_handling_score') ?? 0, 2),
            'avg_closing' => round(CallQualityMetric::avg('closing_score') ?? 0, 2),
            'avg_professionalism' => round(CallQualityMetric::avg('professionalism_score') ?? 0, 2),
            'avg_total_score' => round(CallQualityMetric::avg('percentage_score') ?? 0, 2),
        ];

        // أفضل/أسوأ الوكلاء
        $topAgents = \App\Models\Admin::select('admins.uuid', 'admins.name')
            ->join('call_records', 'admins.uuid', '=', 'call_records.agent_id')
            ->join('call_reviews', 'call_records.id', '=', 'call_reviews.call_record_id')
            ->join('call_quality_metrics', 'call_reviews.id', '=', 'call_quality_metrics.call_review_id')
            ->selectRaw('COUNT(call_quality_metrics.id) as metric_count')
            ->selectRaw('AVG(call_quality_metrics.percentage_score) as avg_score')
            ->groupBy('admins.uuid', 'admins.name')
            ->orderBy('avg_score', 'desc')
            ->limit(5)
            ->get();

        $bottomAgents = \App\Models\Admin::select('admins.uuid', 'admins.name')
            ->join('call_records', 'admins.uuid', '=', 'call_records.agent_id')
            ->join('call_reviews', 'call_records.id', '=', 'call_reviews.call_record_id')
            ->join('call_quality_metrics', 'call_reviews.id', '=', 'call_quality_metrics.call_review_id')
            ->selectRaw('COUNT(call_quality_metrics.id) as metric_count')
            ->selectRaw('AVG(call_quality_metrics.percentage_score) as avg_score')
            ->groupBy('admins.uuid', 'admins.name')
            ->orderBy('avg_score', 'asc')
            ->limit(5)
            ->get();

        // بيانات الرسم البياني
        $chartData = [
            'categories' => [
                __('الترحيب'),
                __('معرفة المنتج'),
                __('التواصل'),
                __('معالجة الاعتراضات'),
                __('الإغلاق'),
                __('الاحترافية'),
            ],
            'scores' => [
                $stats['avg_greeting'],
                $stats['avg_product_knowledge'],
                $stats['avg_communication'],
                $stats['avg_objection_handling'],
                $stats['avg_closing'],
                $stats['avg_professionalism'],
            ]
        ];

        return view('Admin.AdminControl.SalesManager.call-reviews.metrics-report', compact(
            'metrics', 'agents', 'stats', 'topAgents', 'bottomAgents', 'chartData'
        ));
    }

    /**
     * الحصول على تسمية المعيار
     */
    private function getLabel($key)
    {
        $labels = [
            'greeting' => __('الترحيب'),
            'product_knowledge' => __('معرفة المنتج'),
            'communication' => __('التواصل'),
            'objection_handling' => __('معالجة الاعتراضات'),
            'closing' => __('الإغلاق'),
            'professionalism' => __('الاحترافية'),
        ];

        return $labels[$key] ?? $key;
    }
}
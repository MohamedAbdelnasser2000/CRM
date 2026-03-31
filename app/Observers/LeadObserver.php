<?php

namespace App\Observers;

use App\Models\Lead;
use App\Models\LeadSource;
use Illuminate\Support\Facades\DB;

class LeadObserver
{
    /**
     * Handle the Lead "created" event.
     */
    public function created(Lead $lead): void
    {
        if (!$lead->source_id) {
            return;
        }

        $sourceId = $lead->source_id;

        // تحديث جميع المؤشرات + النسب في استعلام واحد
        LeadSource::where('id', $sourceId)->update([
            'leads_count' => DB::raw('leads_count + 1'),
            'qualification_rate' => DB::raw('CASE WHEN (leads_count + 1) > 0 THEN (qualified_count * 100.0 / (leads_count + 1)) ELSE 0 END'),
            'conversion_rate' => DB::raw('CASE WHEN (leads_count + 1) > 0 THEN (converted_count * 100.0 / (leads_count + 1)) ELSE 0 END'),
        ]);
    }

    /**
     * Handle the Lead "updated" event.
     */
    public function updated(Lead $lead): void
    {
        if (!$lead->source_id) {
            return;
        }

        $originalStatus = $lead->getOriginal('status');
        $newStatus = $lead->status;

        if ($originalStatus === $newStatus) {
            return;
        }

        $sourceId = $lead->source_id;

        // عرّف حالاتك الفعلية هنا
        $qualifiedStatuses = ['contacted', 'interested', 'follow_up'];
        $convertedStatuses = ['enrolled', 'paid', 'completed'];

        $wasQualified = in_array($originalStatus, $qualifiedStatuses);
        $isNowQualified = in_array($newStatus, $qualifiedStatuses);

        $wasConverted = in_array($originalStatus, $convertedStatuses);
        $isNowConverted = in_array($newStatus, $convertedStatuses);

        DB::transaction(function () use (
            $sourceId,
            $wasQualified, $isNowQualified,
            $wasConverted, $isNowConverted
        ) {
            $updates = [
                'leads_count' => DB::raw('leads_count'), // لا تغيير في العدد الكلي
            ];

            // تحديث qualified_count
            if ($wasQualified && !$isNowQualified) {
                $updates['qualified_count'] = DB::raw('qualified_count - 1');
            } elseif (!$wasQualified && $isNowQualified) {
                $updates['qualified_count'] = DB::raw('qualified_count + 1');
            } else {
                $updates['qualified_count'] = DB::raw('qualified_count');
            }

            // تحديث converted_count
            if ($wasConverted && !$isNowConverted) {
                $updates['converted_count'] = DB::raw('converted_count - 1');
            } elseif (!$wasConverted && $isNowConverted) {
                $updates['converted_count'] = DB::raw('converted_count + 1');
            } else {
                $updates['converted_count'] = DB::raw('converted_count');
            }

            // حساب النسب بعد التحديث
            $updates['qualification_rate'] = DB::raw('CASE WHEN leads_count > 0 THEN (qualified_count * 100.0 / leads_count) ELSE 0 END');
            $updates['conversion_rate'] = DB::raw('CASE WHEN leads_count > 0 THEN (converted_count * 100.0 / leads_count) ELSE 0 END');

            LeadSource::where('id', $sourceId)->update($updates);
        });
    }

    /**
     * Handle the Lead "deleted" event.
     */
    public function deleted(Lead $lead): void
    {
        if (!$lead->source_id) {
            return;
        }

        $sourceId = $lead->source_id;
        $status = $lead->status;

        $qualifiedStatuses = ['contacted', 'interested', 'follow_up'];
        $convertedStatuses = ['enrolled', 'paid', 'completed'];

        $updates = [
            'leads_count' => DB::raw('leads_count - 1'),
        ];

        if (in_array($status, $qualifiedStatuses)) {
            $updates['qualified_count'] = DB::raw('qualified_count - 1');
        } else {
            $updates['qualified_count'] = DB::raw('qualified_count');
        }

        if (in_array($status, $convertedStatuses)) {
            $updates['converted_count'] = DB::raw('converted_count - 1');
        } else {
            $updates['converted_count'] = DB::raw('converted_count');
        }

        // حساب النسب مع التعامل مع القسمة على صفر
        $updates['qualification_rate'] = DB::raw('CASE WHEN (leads_count - 1) > 0 THEN (qualified_count * 100.0 / (leads_count - 1)) ELSE 0 END');
        $updates['conversion_rate'] = DB::raw('CASE WHEN (leads_count - 1) > 0 THEN (converted_count * 100.0 / (leads_count - 1)) ELSE 0 END');

        LeadSource::where('id', $sourceId)->update($updates);
    }

    /**
     * Handle the Lead "restored" event.
     */
    public function restored(Lead $lead): void
    {
        $this->created($lead);
    }
}
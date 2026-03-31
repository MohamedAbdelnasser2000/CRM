<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentFinancialPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\EnrollmentFinancialPlan::class);
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => 'required|exists:enrollments,id',
            'assessment_id' => 'nullable|uuid|exists:financial_assessments,id',
            'policy_id' => 'required|uuid|exists:payment_policies,id',
            'total_amount_after_discount' => 'required|numeric|min:0',
            'plan_type' => ['required', Rule::in(['full_payment', 'installment_plan', 'scholarship'])],
            'installments' => 'nullable|array|required_if:plan_type,installment_plan',
            'installments.*.amount' => 'required_with:installments|numeric|min:0',
            'installments.*.due_date' => 'required_with:installments|date|after_or_equal:today',
        ];
    }
}
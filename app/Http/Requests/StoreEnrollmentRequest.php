<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Enrollment::class);
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|uuid|exists:students,id',
            'course_instance_id' => 'required|uuid|exists:course_instances,id',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => ['nullable', Rule::in(['pending', 'partial', 'paid', 'waived'])],
            'enrollment_status' => ['nullable', Rule::in(['active', 'dropped', 'completed', 'failed'])],
        ];
    }
}
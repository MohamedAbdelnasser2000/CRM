<?php

namespace App\Exports;

use App\Models\CourseInstance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CourseInstanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = CourseInstance::with(['course', 'instructor', 'room', 'course.courseType']);

        if (!empty($this->filters['course_search'])) {
            $query->whereHas('course', function($q) {
                $q->where(function($sub) {
                    $sub->where('title_ar', 'like', '%'.$this->filters['course_search'].'%')
                        ->orWhere('title_en', 'like', '%'.$this->filters['course_search'].'%');
                });
            });
        }

        if (!empty($this->filters['course_type'])) {
            $query->whereHas('course', function($q) {
                $q->where('course_type_id', $this->filters['course_type']);
            });
        }

        if (!empty($this->filters['instructor_search'])) {
            $query->whereHas('instructor', function($q) {
                $q->where('name', 'like', '%'.$this->filters['instructor_search'].'%');
            });
        }

        if (!empty($this->filters['start_date'])) {
            $query->where('start_date', '>=', $this->filters['start_date']);
        }

        if (!empty($this->filters['end_date'])) {
            $query->where('end_date', '<=', $this->filters['end_date']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'اسم الدورة',
            'نوع الدورة',
            'المدرب',
            'القاعة',
            'تاريخ البدء',
            'تاريخ الانتهاء',
            'الحد الأقصى للطلاب',
            'الحالة',
            'ملاحظات',
            'تاريخ الإنشاء',
        ];
    }

    public function map($instance): array
    {
        return [
            $instance->id,
            $instance->course ? $instance->course->title : '',
            ($instance->course && $instance->course->courseType) ? $instance->course->courseType->name : '',
            $instance->instructor ? $instance->instructor->name : '',
            $instance->room ? $instance->room->name : '',
            $instance->start_date ? \Carbon\Carbon::parse($instance->start_date)->format('Y-m-d') : '',
            $instance->end_date ? \Carbon\Carbon::parse($instance->end_date)->format('Y-m-d') : '',
            $instance->max_students,
            $this->getStatusArabic($instance->status),
            $instance->notes,
            $instance->created_at ? $instance->created_at->format('Y-m-d H:i') : '',
        ];
    }

    private function getStatusArabic($status)
    {
        $statuses = [
            'scheduled' => 'مجدول',
            'ongoing' => 'جاري التنفيذ',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
        ];
        return $statuses[$status] ?? $status;
    }
}
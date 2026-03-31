<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StaffTemplateExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        // صف فارغ لتوضيح أن البيانات تبدأ من السطر الثاني
        return collect([[]]);
    }

    public function headings(): array
    {
        return [
            'first_name',           // الاسم الأول (مطلوب)
            'last_name',            // الاسم الأخير (مطلوب)
            'email',                // البريد الإلكتروني (فريد، مطلوب)
            'emailnotifi',          // بريد الإشعارات (اختياري)
            'phone',                // رقم الهاتف (اختياري)
            'gender',               // النوع: male أو female (مطلوب)
            'position',             // الوظيفة (اختياري)
            'hire_date',            // تاريخ التعيين (YYYY-MM-DD، مطلوب)
            'employment_type',      // نوع التوظيف: full_time / part_time / contractor (مطلوب)
            'department_id',        // معرف القسم (ID رقمي، اختياري)
            'salary_type',          // نوع الراتب: hourly / daily / weekly / monthly (مطلوب)
            'salary_amount',        // مبلغ الراتب (رقم، مطلوب)
            'has_system_access',    // الوصول للنظام: 1 أو 0 (اختياري)
            'role_id',              // معرف الدور (ID رقمي، مطلوب إذا كان has_system_access = 1)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // تنسيق العناوين: غامق وخلفية صفراء فاتحة
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFCC']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 25,
            'D' => 25,
            'E' => 15,
            'F' => 12,
            'G' => 15,
            'H' => 12,
            'I' => 18,
            'J' => 15,
            'K' => 15,
            'L' => 15,
            'M' => 20,
            'N' => 10,
        ];
    }
}
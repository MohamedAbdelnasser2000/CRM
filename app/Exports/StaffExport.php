<?php

namespace App\Exports;

use App\Models\Staff;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StaffExport implements FromCollection, WithHeadings, WithMapping
{
    protected $departmentId;

    public function __construct($departmentId = null)
    {
        $this->departmentId = $departmentId;
    }

    public function collection()
    {
        $query = Staff::with('department', 'role', 'adminAccount');

        if ($this->departmentId) {
            $query->where('department_id', $this->departmentId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Hire Date',
            'Gender',
            'Position',
            'Employment Type',
            'Department Name',
            'Salary Amount (EGP)',
            'Salary Type',
            'Has System Access',
            'Admin Account Email',
            'Role Name',
            'Created At',
            'Updated At',
        ];
    }

    public function map($staff): array
    {
        return [
            $staff->id,
            $staff->first_name,
            $staff->last_name,
            $staff->email,
            $staff->phone ?? '',
            $staff->hire_date ? $staff->hire_date->format('Y-m-d') : '',
            $staff->gender ?? '',
            $staff->position ?? '',
            $staff->employment_type ?? '',
            $staff->department?->name ?? 'N/A',
            $staff->salary_amount ?? 0,
            $staff->salary_type ?? 'monthly',
            $staff->has_system_access ? 'Yes' : 'No',
            $staff->adminAccount?->email ?? 'N/A',
            $staff->role?->name ?? 'N/A',
            $staff->created_at ? $staff->created_at->format('Y-m-d H:i:s') : '',
            $staff->updated_at ? $staff->updated_at->format('Y-m-d H:i:s') : '',
        ];
    }
}
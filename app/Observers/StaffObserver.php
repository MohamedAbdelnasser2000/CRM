<?php

namespace App\Observers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;

class StaffObserver
{
    /**
     * Handle the Staff "created" event.
     * 
     * - زيادة employee_count في القسم المخصص
     * - تحديث جميع الأقسام الأم تلقائيًا
     */
    public function created(Staff $staff): void
    {
        if (!$staff->department_id) {
            return;
        }

        // تحديث القسم الحالي وجميع الأقسام الأم
        $this->updateEmployeeCount($staff->department_id, 1);
    }

    /**
     * Handle the Staff "updated" event.
     * 
     * - إذا تغيّر القسم: نقصان من القسم القديم، زيادة في القسم الجديد
     */
    public function updated(Staff $staff): void
    {
        $originalDepartment = $staff->getOriginal('department_id');
        $newDepartment = $staff->department_id;

        if ($originalDepartment === $newDepartment) {
            return;
        }

        // نقصان من القسم القديم (إذا كان موجودًا)
        if ($originalDepartment) {
            $this->updateEmployeeCount($originalDepartment, -1);
        }

        // زيادة في القسم الجديد (إذا كان موجودًا)
        if ($newDepartment) {
            $this->updateEmployeeCount($newDepartment, 1);
        }
    }

    /**
     * Handle the Staff "deleted" event.
     * 
     * - نقصان employee_count في القسم المخصص
     * - تحديث جميع الأقسام الأم تلقائيًا
     */
    public function deleted(Staff $staff): void
    {
        if (!$staff->department_id) {
            return;
        }

        $this->updateEmployeeCount($staff->department_id, -1);
    }

    /**
     * Handle the Staff "restored" event.
     */
    public function restored(Staff $staff): void
    {
        $this->created($staff);
    }

    /**
     * تحديث عدّاد الموظفين للقسم وجميع أقسامه الأم.
     */
    private function updateEmployeeCount(string $departmentId, int $delta): void
    {
        // جلب سلسلة الأقسام الأم (من القسم المحدد حتى الجذر)
        $ancestors = $this->getAncestorIds($departmentId);

        // تحديث جميع الأقسام في سلسلة واحدة
        DB::transaction(function () use ($ancestors, $delta) {
            foreach ($ancestors as $deptId) {
                if ($delta > 0) {
                    Department::where('id', $deptId)->increment('employee_count', $delta);
                } else {
                    Department::where('id', $deptId)->decrement('employee_count', abs($delta));
                }
            }
        });
    }

    /**
     * جلب جميع معرفات الأقسام الأم (بما في ذلك القسم نفسه).
     */
    private function getAncestorIds(string $departmentId): array
    {
        $ancestors = [];
        $currentId = $departmentId;

        while ($currentId) {
            $ancestors[] = $currentId;
            
            // جلب parent_id للقسم الحالي
            $parentId = Department::where('id', $currentId)
                ->value('parent_id');
                
            $currentId = $parentId;
        }

        return $ancestors;
    }
}
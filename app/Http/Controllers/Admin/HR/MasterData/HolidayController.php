<?php
namespace App\Http\Controllers\Admin\HR\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Holiday;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_holidays')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $query = Holiday::query();

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        $holidays = $query->orderBy('date')->paginate(20);

        return view('Admin.AdminControl.HR.MasterData.Holidays.index', compact('holidays'));
    }

    public function create()
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_holiday')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        return view('Admin.AdminControl.HR.MasterData.Holidays.create');
    }

    public function store(Request $request)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_holiday')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'is_recurring' => ['nullable', 'boolean'],
        ]);

        $validated['is_recurring'] = $request->filled('is_recurring');

        Holiday::create($validated);

        return redirect()
            ->route('HR.manager.holidays.index')
            ->with('success', __('HR.HolidayCreatedSuccessfully'));
    }

    public function show(string $id)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_holidays')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        $holiday = Holiday::findOrFail($id);
        return view('Admin.AdminControl.HR.MasterData.Holidays.show', compact('holiday'));
    }

    public function edit(string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_holiday')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $holiday = Holiday::findOrFail($id);
        return view('Admin.AdminControl.HR.MasterData.Holidays.edit', compact('holiday'));
    }

    public function update(Request $request, string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_holiday')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $holiday = Holiday::findOrFail($id);

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'is_recurring' => ['nullable', 'boolean'],
        ]);

        $validated['is_recurring'] = $request->filled('is_recurring');

        $holiday->update($validated);

        return redirect()
            ->route('HR.manager.holidays.index')
            ->with('success', __('HR.HolidayUpdatedSuccessfully'));
    }

    public function destroy(string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('delete_holiday')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return redirect()
            ->route('HR.manager.holidays.index')
            ->with('success', __('HR.HolidayDeletedSuccessfully'));
    }
}
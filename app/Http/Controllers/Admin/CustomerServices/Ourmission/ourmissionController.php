<?php

namespace App\Http\Controllers\Admin\CustomerServices\Ourmission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\OurMission; // ← التصحيح الأهم!

class OurMissionController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $query = OurMission::query();
        
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $missions = $query->orderBy('order')->paginate(15);
        return view('Admin.AdminControl.customer-services.OurMission.index', compact('missions','settings' , 'admin'));
    }

    public function create()
{
    $admin = Auth::guard('admin')->user();
    $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
    return view('Admin.AdminControl.customer-services.OurMission.create', compact('admin', 'settings'));
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',
            'order' => 'required|integer|unique:ourmission,order'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            OurMission::create($request->only(['title', 'title_ar', 'icon', 'order']));
            return redirect()->route('ourmission.index')->with('success', 'تمت الإضافة بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحفظ.');
        }
    }

    public function edit(OurMission $ourmission)
{
    $admin = Auth::guard('admin')->user();
    $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
    return view('Admin.AdminControl.customer-services.OurMission.edit', compact('ourmission', 'admin', 'settings'));
}

    public function update(Request $request, OurMission $ourmission)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',
            'order' => 'required|integer|unique:ourmission,order,' . $ourmission->id
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $ourmission->update($request->only(['title', 'title_ar', 'icon', 'order']));
            return redirect()->route('ourmission.index')->with('success', 'تم التحديث بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء التحديث.');
        }
    }

    public function destroy(OurMission $ourmission)
    {
        try {
            $ourmission->delete();
            return redirect()->route('ourmission.index')->with('success', 'تم الحذف بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف.');
        }
    }
}
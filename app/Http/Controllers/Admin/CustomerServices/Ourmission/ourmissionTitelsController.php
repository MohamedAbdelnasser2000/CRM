<?php

namespace App\Http\Controllers\Admin\CustomerServices\Ourmission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Models\OurMissionTitel; // ← اسم النموذج المُصحح

class OurMissionTitelsController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = OurMissionTitel::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $ourmissionTitels = $query->latest()->paginate(10);
        return view('Admin.AdminControl.customer-services.OurmissionTitel.index', compact('admin', 'ourmissionTitels', 'settings'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.OurmissionTitel.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
        ], [
            'title_en.required' => __('Admin.The English title field is required.'),
            'title_ar.required' => __('Admin.The Arabic title field is required.'),
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        OurMissionTitel::create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
        ]);

        return redirect()->route('ourmissionTitel.index')->with('success', __('Admin.Record created successfully.'));
    }

    public function edit(OurMissionTitel $ourmissionTitel)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.OurmissionTitel.edit', compact('admin', 'ourmissionTitel', 'settings'));
    }

    public function update(Request $request, OurMissionTitel $ourmissionTitel)
    {
        $validator = Validator::make($request->all(), [
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
        ], [
            'title_en.required' => __('Admin.The English title field is required.'),
            'title_ar.required' => __('Admin.The Arabic title field is required.'),
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $ourmissionTitel->update([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
        ]);

        return redirect()->route('ourmissionTitel.index')->with('success', __('Admin.Record updated successfully.'));
    }

    public function destroy(OurMissionTitel $ourmissionTitel)
    {
        $ourmissionTitel->delete();
        return redirect()->route('ourmissionTitel.index')->with('success', __('Admin.Record deleted successfully.'));
    }
}
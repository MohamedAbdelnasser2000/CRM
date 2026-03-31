<?php

namespace App\Http\Controllers\Admin\CustomerServices\AboutUs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Models\AboutTitel;

class AboutTitelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $query = AboutTitel::query();

        // Apply search if requested
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $aboutTitels = $query->latest()->paginate(10);
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.customer-services.WhoAreWETitel.index', compact('admin', 'aboutTitels', 'settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.WhoAreWETitel.create', compact('admin', 'settings'));
    }

    /**
     * Store a newly created resource in storage.
     */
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

        AboutTitel::create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
        ]);

        return redirect()->route('aboutTitel.index')->with('success', __('Admin.Record created successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AboutTitel $aboutTitel)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.WhoAreWETitel.edit', compact('admin', 'aboutTitel', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AboutTitel $aboutTitel)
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

        $aboutTitel->update([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
        ]);

        return redirect()->route('about.index')->with('success', __('Admin.Record updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AboutTitel $aboutTitel)
    {
        $aboutTitel->delete();
        return redirect()->route('aboutTitel.index')->with('success', __('Admin.Record deleted successfully.'));
    }
}
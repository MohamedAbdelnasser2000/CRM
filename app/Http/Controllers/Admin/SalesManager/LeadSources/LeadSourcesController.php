<?php

namespace App\Http\Controllers\Admin\SalesManager\LeadSources;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Cache;
use App\Models\LeadSource;
use App\Models\Admin;

class LeadSourcesController extends Controller
{
    /**
     * Display a listing of the lead sources.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $query = LeadSource::with('creator', 'updater');

        // 🔍 بحث حسب الاسم (يدعم ثنائي اللغة)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_ar', 'like', "%{$search}%");
            });
        }

        // 📁 تصفية حسب التصنيف
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // ✅ تصفية حسب الحالة
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $leadSources = $query->latest()->paginate(15);

        // 💡 تصنيفات فريدة لـ الفيلتر
        $categories = LeadSource::select('category')->whereNotNull('category')->distinct()->pluck('category');

        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.SalesManager.lead-sources.index', compact(
            'admin', 'leadSources', 'categories', 'settings'
        ));
    }

    /**
     * Show the form for creating a new lead source.
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.SalesManager.lead-sources.create', compact('admin', 'settings'));
    }

    /**
     * Store a newly created lead source in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'total_cost' => 'required|numeric|min:0',
            'total_revenue' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'is_trackable' => 'boolean',
            'is_manual_entry_allowed' => 'boolean',
        ], [], [
            'name_en' => __('Admin.Name (EN)'),
            'name_ar' => __('Admin.Name (AR)'),
            'total_cost' => __('Admin.Total Cost'),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }

        $data = $request->only([
            'name_en', 'name_ar', 'description_en', 'description_ar',
            'category', 'total_cost', 'total_revenue',
            'is_active', 'is_trackable', 'is_manual_entry_allowed'
        ]);

        $data['created_by'] = Auth::guard('admin')->id();
        $data['updated_by'] = Auth::guard('admin')->id();

        // 🚀 الحفظ
        $leadSource = LeadSource::create($data);

        return redirect()->route('sales.manager.lead-sources.index')
                         ->with('success', __('Admin.LeadSourceCreatedSuccessfully'));
    }

    /**
     * Show the form for editing the specified lead source.
     */
    public function edit(LeadSource $leadSource)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.SalesManager.lead-sources.edit', compact('admin', 'leadSource', 'settings'));
    }

    /**
     * Update the specified lead source in storage.
     */
    public function update(Request $request, LeadSource $leadSource)
    {
        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'total_cost' => 'required|numeric|min:0',
            'total_revenue' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'is_trackable' => 'boolean',
            'is_manual_entry_allowed' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }

        $data = $request->only([
            'name_en', 'name_ar', 'description_en', 'description_ar',
            'category', 'total_cost', 'total_revenue',
            'is_active', 'is_trackable', 'is_manual_entry_allowed'
        ]);

        $data['updated_by'] = Auth::guard('admin')->id();

        $leadSource->update($data);

        return redirect()->route('sales.manager.lead-sources.index')
                         ->with('success', __('Admin.LeadSourceUpdatedSuccessfully'));
    }

    /**
     * Remove the specified lead source from storage (soft delete).
     */
    public function destroy(LeadSource $leadSource)
    {
        $leadSource->delete(); // Soft delete

        return redirect()->route('sales.manager.lead-sources.index')
                         ->with('success', __('Admin.LeadSourceDeletedSuccessfully'));
    }

    /**
     * Restore a soft-deleted lead source.
     */
    public function restore($id)
    {
        $leadSource = LeadSource::withTrashed()->findOrFail($id);
        $leadSource->restore();

        return redirect()->route('sales.manager.lead-sources.index')
                         ->with('success', __('Admin.LeadSourceRestoredSuccessfully'));
    }

    /**
     * Display trashed lead sources.
     */
    public function trashed(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $query = LeadSource::onlyTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_ar', 'like', "%{$search}%");
            });
        }

        $trashedSources = $query->latest()->paginate(15);
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.SalesManager.lead-sources.trashed', compact('admin', 'trashedSources', 'settings'));
    }

    /**
     * Force delete a lead source.
     */
    public function forceDelete($id)
    {
        $leadSource = LeadSource::withTrashed()->findOrFail($id);
        $leadSource->forceDelete();

        return redirect()->route('sales.manager.lead-sources.index')
                         ->with('success', __('Admin.LeadSourcePermanentlyDeleted'));
    }

    /**
     * Manual refresh stats for a lead source.
     */
    public function refreshStats(LeadSource $leadSource)
    {
        if (!$leadSource->is_trackable) {
            return redirect()->back()->with('error', __('Admin.SourceNotTrackable'));
        }

        $leadSource->refreshFromLeads();

        return redirect()->back()->with('success', __('Admin.StatsRefreshedSuccessfully'));
    }
}
<?php 
namespace App\Http\Controllers\Admin\CustomerServices\OurVision;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Models\OurVisionTitel;

class OurvisionTitelsController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = OurVisionTitel::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $ourvisionTitel = $query->latest()->paginate(10);
        return view('Admin.AdminControl.customer-services.OurVisionTitel.index', compact('admin', 'ourvisionTitel', 'settings'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.OurVisionTitel.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        OurVisionTitel::create($request->only(['title_en', 'title_ar']));

        return redirect()->route('ourvisionTitel.index')
            ->with('success', __('Admin.Record created successfully.'));
    }

    public function edit(OurVisionTitel $ourvisionTitel)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.OurVisionTitel.edit', compact('admin', 'ourvisionTitel', 'settings'));
    }

    public function update(Request $request, OurVisionTitel $ourvisionTitel)
{
    $validator = Validator::make($request->all(), [
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $ourvisionTitel->update($request->only(['title_en', 'title_ar']));

    return redirect()->route('ourvisionTitel.index')
        ->with('success', __('Admin.Record updated successfully.'));
}

    public function destroy(OurVisionTitel $ourvisionTitel)
    {
        $ourvisionTitel->delete();
        return redirect()->route('ourvisionTitel.index')
            ->with('success', __('Admin.Record deleted successfully.'));
    }
}
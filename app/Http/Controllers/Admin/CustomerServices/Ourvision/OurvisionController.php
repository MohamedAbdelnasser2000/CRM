<?php
 
namespace App\Http\Controllers\Admin\CustomerServices\OurVision;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\OurVision; // ← التصحيح الأهم!

class OurvisionController extends Controller
{
     public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = OurVision::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $ourvision = $query->orderBy('order')->paginate(15);
        return view('Admin.AdminControl.customer-services.OurVision.index', compact('admin', 'ourvision', 'settings'));
    }

    public function create()
{
    $admin = Auth::guard('admin')->user();
    $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
    return view('Admin.AdminControl.customer-services.OurVision.create', compact('admin', 'settings'));
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',
            'order' => 'required|integer|unique:OurVision,order'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            OurVision::create($request->only(['title', 'title_ar', 'icon', 'order']));
            return redirect()->route('ourvision.index')->with('success', 'تمت الإضافة بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحفظ.');
        }
    }

    public function edit(OurVision $ourvision)
{
    $admin = Auth::guard('admin')->user();
    $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
    return view('Admin.AdminControl.customer-services.OurVision.edit', compact('ourvision', 'admin', 'settings'));
}

    public function update(Request $request, OurVision $ourvision)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',
            'order' => 'required|integer|unique:ourvision,order,' . $ourvision->id
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $ourvision->update($request->only(['title', 'title_ar', 'icon', 'order']));
            return redirect()->route('ourvision.index')->with('success', 'تم التحديث بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء التحديث.');
        }
    }

    public function destroy(OurVision $ourvision)
    {
        try {
            $ourvision->delete();
            return redirect()->route('ourvision.index')->with('success', 'تم الحذف بنجاح.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف.');
        }
    }
}
<?php

namespace App\Http\Controllers\Admin\CustomerServices\Banner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage; 
use Intervention\Image\Facades\Image;  
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'غير مصرح لك بالدخول.');
        }

        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $searchQuery = $request->input('search');

        $banners = Banner::when($searchQuery, function ($query, $search) {
                return $query->where('title_ar', 'like', "%{$search}%")
                             ->orWhere('title_en', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('Admin.AdminControl.customer-services.Banner.index', compact('banners', 'admin', 'searchQuery', 'settings'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'غير مصرح لك بالدخول.');
        }
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.customer-services.Banner.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar'          => 'required|string',
            'title_en'          => 'required|string',
            'description_ar'    => 'nullable|string',
            'description_en'    => 'nullable|string',
            'image'             => 'required|image|mimes:jpeg,jpg,png,gif',
            'button_title_ar'   => 'nullable|string',
            'button_title_en'   => 'nullable|string',
            'button_link'       => 'nullable|url',
            'order'             => 'nullable|integer',
            'is_active'         => 'boolean',
            'start_at'          => 'nullable|date',
            'end_at'            => 'nullable|date|after_or_equal:start_at',
        ]);

        // 1. احفظ الصورة الأصلية (Laravel يولّد اسمًا عشوائيًا مثل: banners/abc123.png)
        $originalPath = $request->file('image')->store('banners', 'public');
        $validated['image'] = $originalPath;

        // 2. استخرج اسم الملف بدون الامتداد من المسار الذي أنشأه Laravel
        $filenameWithoutExt = pathinfo($originalPath, PATHINFO_FILENAME); // مثال: abc123

        // 3. أنشئ مسار WebP بنفس الاسم
        $webpPath = "banners/{$filenameWithoutExt}.webp";

        // 4. تحويل الصورة إلى WebP باستخدام نفس الملف المرفوع
        $manager = new ImageManager(new Driver());
        $image = $manager->read($request->file('image'));
        Storage::disk('public')->put($webpPath, $image->toWebp(85)); // جودة 85%

        Banner::create($validated);
        Cache::forget('banners_active');

        return redirect()->route('banners.index')->with('success', 'تم إضافة البانر بنجاح مع دعم WebP');
    }

    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'غير مصرح لك بالدخول.');
        }
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $banner = Banner::findOrFail($id);
        return view('Admin.AdminControl.customer-services.Banner.edit', compact('banner', 'admin', 'settings'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title_ar'          => 'required|string',
            'title_en'          => 'required|string',
            'description_ar'    => 'nullable|string',
            'description_en'    => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,gif', // ← nullable الآن
            'button_title_ar'   => 'nullable|string',
            'button_title_en'   => 'nullable|string',
            'button_link'       => 'nullable|url',
            'order'             => 'nullable|integer',
            'is_active'         => 'boolean',
            'start_at'          => 'nullable|date',
            'end_at'            => 'nullable|date|after_or_equal:start_at',
        ]);

        // التعامل مع الصورة (إذا تم رفع واحدة جديدة)
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة من الـ storage
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $imagePath = $request->file('image')->store('banners', 'public');
            $validated['image'] = $imagePath;
        }

        $banner->update($validated);

        // ✅ مسح كاش البانرز النشطة بعد التعديل
        Cache::forget('banners_active');

        return redirect()->route('banners.index')->with('success', 'تم تحديث البانر بنجاح');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        // حذف الصورة من الـ storage
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        // ✅ مسح كاش البانرز النشطة بعد الحذف
        Cache::forget('banners_active');

        return redirect()->route('banners.index')->with('success', 'تم حذف البانر بنجاح');
    }
}
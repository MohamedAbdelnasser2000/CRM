<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OurTeam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Import DB facade for database operations
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\Admin;
use App\Models\AboutUs;
use App\Models\Partation;
use App\Models\Item as ModelsItem;
use App\Models\Blog;
use App\Models\OurServices;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
class OurTeamController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
        $OurTeam = Cache::remember('our_team_all', 3600, function () {
            return OurTeam::orderBy('order')->get();
        });
        
        $settings =\App\Models\Settings::first();
        return view('Admin.our_team.edit', compact('OurTeam', 'admin','settings'));
    }
  
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
                $settings =\App\Models\Settings::first();

        return view('Admin.our_team.create', compact('admin','settings'));
    }

    public function store(Request $request)
    {
        // التحقق من صلاحية المشرف
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized access.');
        }
        //dd($request->all());
        $data = $request->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'position_ar' => 'required|string',
            'position_en' => 'required|string',  
            'bio_ar' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'image' => 'nullable|image',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $team = new OurTeam();
        $team->name_ar = $data['name_ar'];
        $team->name_en = $data['name_en'];
        $team->position_ar = $data['position_ar'];
        $team->position_en = $data['position_en'];
        $team->bio_ar = $data['bio_ar'] ?? null;
        $team->bio_en = $data['bio_en'] ?? null;
        $team->facebook = $data['facebook'] ?? null;
        $team->twitter = $data['twitter'] ?? null;
        $team->linkedin = $data['linkedin'] ?? null;    
        $team->instagram = $data['instagram'] ?? null;
        $team->order = $data['order'] ?? 0;
        $team->is_active = filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN);

        // معالجة وتحزين الصورة
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('team', 'public'); // استخدام نظام التخزين العام
                $team->image = basename($path); // حفظ اسم الملف فقط
            }

        $team->save();
        return redirect()->back()->with('success', 'Team member added successfully!');
    }
    public function search(Request $request)
    { 
        $currentLocale = LaravelLocalization::getCurrentLocale();

        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $searchQuery = $request->input('search');

        $OurTeam = OurTeam::search($searchQuery)
            ->paginate(15);

        return view('Admin.our_team.edit', compact('OurTeam', 'admin', 'searchQuery'));
    }
    

    public function update(Request $request, $id)
    {
        $member = OurTeam::findOrFail($id);
        $data = $request->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'position_ar' => 'required|string',
            'position_en' => 'required|string',  
            'bio_ar' => 'nullable|string|max:210',
            'bio_en' => 'nullable|string|max:210',
            'image' => 'nullable|image',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // معالجة وتحزين الصورة الجديدة فقط إذا رفعت
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
            $data['image'] = basename($path);

            if ($member->image) {
                Storage::disk('public')->delete('team/' . $member->image);
            }
        }

        // تحديث بيانات العضو مع البيانات الجديدة (بما في ذلك الصورة إذا تم رفعها)
        $member->update($data);

        return redirect()->back()->with('success', 'تم التحديث بنجاح');
    }

    public function editteam()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
            // البحث عن المنتج بواسطة ID
            $OurTeam =OurTeam::all();
                    $settings =\App\Models\Settings::first();

            // عرض صفحة التعديل مع بيانات المنتج
            return view('Admin.our_team.edit', compact('OurTeam','admin','settings'));
    }
        public function Editupdate($id)
    {
        $member = OurTeam::findOrFail($id);
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized access.');
        }
        $settings =\App\Models\Settings::first();

        return view('Admin.our_team.update', compact('member', 'admin','settings'));
    }

    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $member = OurTeam::findOrFail($id);
            
            // Delete the image if it exists
            if ($member->image) {
                $imagePath = 'team/' . $member->image;
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
            
            // Delete the record
            $member->delete();

            DB::commit();
            Log::info('OurTeam member deleted successfully', ['id' => $id]);

            return redirect()->back()->with('success', 'تم حذف القسم بنجاح');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting OurTeam member: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء محاولة حذف القسم: ' . $e->getMessage());
        }
    }
 
}

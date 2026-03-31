<?php
 
namespace App\Http\Controllers\Admin\CustomerServices\AboutUs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.WhoAreWE.AddnewAboutUs', compact('admin', 'settings'));
    }

    public function index()
    {
        $admin = Auth::guard('admin')->user();

        // استخدم paginate بدلاً من get() لتفعيل firstItem()
        $informations = Cache::remember('about_us_admin', 60, function () {
            return AboutUs::orderBy('order')->paginate(10); // 10 عناصر لكل صفحة
        });

        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view(
            'Admin.AdminControl.customer-services.WhoAreWE.EditAboutInformation',
            compact('informations','settings', 'admin')
        );
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',    
            'order' => 'required|integer|unique:about_us,order',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['title' , 'title_ar' ,'icon', 'order']);

            AboutUs::create($data);

            DB::commit();
            Log::info('About Us section created successfully');

            return redirect()->route('about.index')->with('success', 'تمت الإضافة بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating About Us section: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء الإضافة.');
        }
    }

    public function editInfo($id)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 403, 'Unauthorized access.');

        $aboutUs = AboutUs::findOrFail($id);
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.WhoAreWE.UpdateAboutUS', compact('aboutUs','settings', 'admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 403, 'Unauthorized access.');

        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'icon' => 'required|string',
            'order' => 'required|integer|unique:about_us,order,' . $id,
        ]);

        DB::beginTransaction();
        try {
            $aboutUs = AboutUs::findOrFail($id);
            $data = $request->only(['title', 'title_ar','icon','order']);


            $aboutUs->update($data);

            DB::commit();
            Log::info('About Us section updated successfully', ['id' => $id]);

            return redirect()->route('about.index')->with('success', 'تم تحديث القسم بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating About Us section: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء التحديث.');
        }
    }

    public function destroy($id)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 403, 'Unauthorized access.');

        DB::beginTransaction();
        try {
            $aboutUs = AboutUs::findOrFail($id);
            if ($aboutUs->image) {
                Storage::delete('public/Aboutus/' . $aboutUs->image);
            }
            $aboutUs->delete();

            DB::commit();
            Log::info('About Us section deleted successfully', ['id' => $id]);

            return redirect()->back()->with('success', 'تم حذف القسم بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting About Us section: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف.');
        }
    }

    public function createEditABOUT(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 403, 'Unauthorized access.');

        $searchQuery = $request->input('search');

        $informations = AboutUs::query()
            ->when($searchQuery, function ($query) use ($searchQuery) {
                $query->where('title', 'like', '%' . $searchQuery . '%')
                      ->orWhere('title_ar', 'like', '%' . $searchQuery . '%')
                      ->orWhere('description', 'like', '%' . $searchQuery . '%')
                      ->orWhere('description_ar', 'like', '%' . $searchQuery . '%');
            })
            ->orderBy('order')
            ->paginate(15);
            $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.customer-services.WhoAreWE.EditAboutInformation', compact('informations','settings', 'admin', 'searchQuery'));
    }
}

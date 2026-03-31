<?php

namespace App\Http\Controllers\Admin\CustomerServices\settings;

use App\Http\Controllers\Controller;
use App\Models\Settings; // ← اسم الموديل بالحروف الكبيرة (PSR-4)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class settingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return redirect()->route('admin.login')->with('error', 'You must be logged in as an admin to access this page.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $admin = Auth::guard('admin')->user();
        // لا حاجة للكاش هنا لأننا نجلب كل الإعدادات
        $settings = Settings::active()->get()->keyBy('key'); // تحويل Collection إلى Dictionary
        return view('Admin.AdminControl.customer-services.settings.index', compact('settings', 'admin'));
    }

    public function edit()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Settings::active()->get()->keyBy('key');
        return view('Admin.AdminControl.customer-services.settings.edit', compact('settings', 'admin'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'EmailAddress' => 'nullable|email',
            'Location' => 'nullable|string',
            'LocationAr' => 'nullable|string',
            'maplocation' => 'nullable|string',

            'Facebooklink' => 'nullable|url',
            'LinkedinLink' => 'nullable|url',
            'WhatsApplink' => 'nullable|url',
            'instegramApplink' => 'nullable|url',
            'Xlink' => 'nullable|url',
            'TiktokLink' => 'nullable|url',

            'webSiteLogo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'navwebSiteLogo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'WhyChooseUsimage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'ourvisionimage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'ourmissionimage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'blogimage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'ContactUsImage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                // 1. معالجة الصور
                $imageFields = [
                    'webSiteLogo', 'navwebSiteLogo', 'WhyChooseUsimage',
                    'ourvisionimage', 'ourmissionimage', 'blogimage', 'ContactUsImage'
                ];

                foreach ($imageFields as $field) {
                    if ($request->hasFile($field)) {
                        // احصل على الإعداد القديم لحذف الصورة
                        $oldSetting = Settings::where('key', $field)->first();
                        if ($oldSetting && $oldSetting->value) {
                            Storage::disk('public')->delete($oldSetting->value);
                        }

                        // احفظ الصورة الجديدة
                        $path = $request->file($field)->store('company_images', 'public');

                        // حدّث أو أنشئ الإعداد
                        Settings::updateOrCreate(
                            ['key' => $field],
                            [
                                'value' => $path,
                                'group' => 'images',
                                'type' => 'image',
                                'is_active' => true
                            ]
                        );
                    }
                }

                // 2. معالجة الحقول النصية
                $textFields = [
                    'webSiteName_Ar', 'webSiteName_En',
                    'WhyChooseUsTitel_En', 'WhyChooseUsTitel_Ar',
                    'ourvisionTitel_En', 'ourvisionTitel_Ar',
                    'ourmissionTitel_En', 'ourmissionTitel_Ar',
                    'blogTitel_En', 'blogTitel_Ar',
                    'ContactUsTitel_En', 'ContactUsTitel_Ar',
                    'ContactUsSubtitel_En', 'ContactUsSubtitel_Ar',
                    'ContactUsMainTitel_En', 'ContactUsMainTitel_Ar',
                    'ContactUsMainSubtitel_En', 'ContactUsMainSubtitel_Ar',
                    'phone1', 'phone2', 'Location', 'LocationAr',
                    'maplocation', 'EmailAddress',
                    'Facebooklink', 'LinkedinLink', 'WhatsApplink',
                    'instegramApplink', 'Xlink', 'TiktokLink'
                ];

                foreach ($textFields as $field) {
                    $value = $request->input($field);
                    if ($value !== null) {
                        Settings::updateOrCreate(
                            ['key' => $field],
                            [
                                'value' => $value,
                                'group' => $this->getGroupForField($field),
                                'type' => 'text',
                                'is_active' => true
                            ]
                        );
                    }
                }
            });

            // مسح الكاش إذا كنت تستخدمه
            Cache::forget('company_info_admin');

            return redirect()->route('company-info.index')
                ->with('success', __('Admin.settingsUpdatedSuccessfully'));

        } catch (\Exception $e) {
            \Log::error('Settings update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', __('Admin.settingsUpdateFailed'));
        }
    }

    /**
     * Helper method to assign group based on field name
     */
    private function getGroupForField(string $field): string
    {
        if (str_contains($field, 'Titel') || str_contains($field, 'Subtitel')) {
            return 'titles';
        } elseif (in_array($field, ['phone1', 'phone2', 'EmailAddress', 'Location', 'LocationAr', 'maplocation'])) {
            return 'contact';
        } elseif (in_array($field, ['Facebooklink', 'LinkedinLink', 'WhatsApplink', 'instegramApplink', 'Xlink', 'TiktokLink'])) {
            return 'social';
        } else {
            return 'general';
        }
    }
}
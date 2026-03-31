<?php

namespace App\Http\Controllers\Admin\CustomerServices\OurServices;

use App\Http\Controllers\Controller;
use App\Models\OurServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OurServicesController extends Controller
{
    /**
     * عرض الصفحة الرئيسية مع تحديث الخدمات الـ 4
     */
    public function index()
    {
        // جلب الخدمات الموجودة فقط
        $services = OurServices::orderBy('services_number')->get()->keyBy('services_number');
        
        // إنشاء مصفوفة بـ 4 عناصر (استخدام الموجود أو كائن فارغ)
        $servicesArray = [];
        for ($i = 0; $i < 4; $i++) {
            $servicesArray[$i] = $services->has($i) 
                ? $services->get($i) 
                : new OurServices(['services_number' => $i]);
        }
        
        return view('Admin.AdminControl.customer-services.OurServices.Add_OurServices', 
            compact('servicesArray'));
    }

    /**
     * تحديث كل الخدمات دفعة واحدة
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'services' => ['required', 'array', 'size:4'],
            'services.*.services_number' => ['required', 'integer', 'between:0,3'],
            'services.*.services_titleAR' => ['required', 'string', 'min:3', 'max:255'],
            'services.*.services_titleEN' => ['required', 'string', 'min:3', 'max:255'],
            'services.*.services_descriptionAR' => ['required', 'string', 'min:10', 'max:1000'],
            'services.*.services_descriptionEN' => ['required', 'string', 'min:10', 'max:1000'],
            'services.*.icon' => [
                'required',
                'string',
                'max:255',
                'regex:#^(?:fas|far|fal|fab|fad)\sfa-[a-z0-9-]+$#i'
            ],
        ], [
            'services.required' => 'بيانات الخدمات مطلوبة',
            'services.array' => 'يجب أن تكون الخدمات مصفوفة',
            'services.size' => 'يجب أن يكون هناك 4 خدمات بالضبط',
            
            'services.*.services_number.required' => 'رقم الخدمة مطلوب',
            'services.*.services_number.integer' => 'رقم الخدمة يجب أن يكون رقماً',
            'services.*.services_number.between' => 'رقم الخدمة يجب أن يكون بين 0 و 3',
            
            'services.*.services_titleAR.required' => 'عنوان الخدمة بالعربية مطلوب',
            'services.*.services_titleAR.min' => 'عنوان الخدمة بالعربية يجب أن يكون على الأقل 3 أحرف',
            'services.*.services_titleAR.max' => 'عنوان الخدمة بالعربية يجب ألا يتجاوز 255 حرفاً',
            
            'services.*.services_titleEN.required' => 'عنوان الخدمة بالإنجليزية مطلوب',
            'services.*.services_titleEN.min' => 'عنوان الخدمة بالإنجليزية يجب أن يكون على الأقل 3 أحرف',
            'services.*.services_titleEN.max' => 'عنوان الخدمة بالإنجليزية يجب ألا يتجاوز 255 حرفاً',
            
            'services.*.services_descriptionAR.required' => 'وصف الخدمة بالعربية مطلوب',
            'services.*.services_descriptionAR.min' => 'وصف الخدمة بالعربية يجب أن يكون على الأقل 10 أحرف',
            'services.*.services_descriptionAR.max' => 'وصف الخدمة بالعربية يجب ألا يتجاوز 1000 حرف',
            
            'services.*.services_descriptionEN.required' => 'وصف الخدمة بالإنجليزية مطلوب',
            'services.*.services_descriptionEN.min' => 'وصف الخدمة بالإنجليزية يجب أن يكون على الأقل 10 أحرف',
            'services.*.services_descriptionEN.max' => 'وصف الخدمة بالإنجليزية يجب ألا يتجاوز 1000 حرف',
            
            'services.*.icon.required' => 'الأيقونة مطلوبة',
            'services.*.icon.regex' => 'صيغة الأيقونة غير صحيحة. مثال: fas fa-cog',
        ]);

        // تحديث الخدمات الموجودة فقط
        foreach ($validated['services'] as $serviceData) {
            $service = OurServices::where('services_number', $serviceData['services_number'])->first();
            
            if ($service) {
                $service->update([
                    'services_titleAR' => $serviceData['services_titleAR'],
                    'services_titleEN' => $serviceData['services_titleEN'],
                    'services_descriptionAR' => $serviceData['services_descriptionAR'],
                    'services_descriptionEN' => $serviceData['services_descriptionEN'],
                    'icon' => $serviceData['icon'],
                ]);
            }
        }

        return redirect()
            ->route('services.index')
            ->with('success', __('تم حفظ الخدمات بنجاح'));
    }
}
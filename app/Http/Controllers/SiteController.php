<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\LeadSource;               // ← لإصلاح LeadSource::find()
use App\Models\Settings;
use App\Models\Banner;
use App\Models\OurServices;
use App\Models\AboutTitel;
use App\Models\AboutUs;
use App\Models\OurMissionTitel;
use App\Models\OurMission;
use App\Models\CourseInstance;
use App\Models\OurVisionTitel;
use App\Models\OurVision;
use App\Models\CourseType;
use Illuminate\Support\Facades\Validator; // ← لإصلاح Validator::make()
use App\Models\Lead;                     // ← لإصلاح Lead::create()

        
use App\Notifications\NewLeadCreatedNotification; // ← لا تنسَ الاستيراد




class SiteController extends Controller
{
    public function index(Request $request)
    {
        // بيانات الشركة
        $settings = Cache::remember('company_info', 86400, fn() => settings::first());

        // Banners
        $Banners = Cache::remember('banners_active', 3600, function () {
            $now = now();
            return Banner::where('is_active', true)
                ->where(fn($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', $now))
                ->where(fn($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', $now))
                ->orderBy('order')->get();
        });

        // الخدمات
        $services = OurServices::all();

        // عنوان "من نحن"
        $aboutustitels = AboutTitel::all();

        // ميزات "من نحن"
        $features = Cache::remember('about_us_features', 86400, fn() => AboutUs::orderBy('order')->get());

        // الرؤية والرسالة
        $OurMission = OurMission::all();
        $OurMissiontitels = OurMissionTitel::all();
        $OurVision = OurVision::all();
        $OurVisiontitels = OurVisionTitel::all();

        // أنواع الدورات
        $courseTypes = CourseType::withCount([
            'instances as instance_count' => function ($query) {
                $query->where('course_instances.is_active', true);
            }
        ])
        ->where('is_active', true)
        ->orderBy('order')
        ->take(4)
        ->get();

        return view('welcome', compact(
            'settings',
            'Banners',
            'services',
            'aboutustitels',
            'features',
            'OurMission',
            'OurMissiontitels',
            'OurVision',
            'OurVisiontitels',
            'courseTypes'
        ));
    }

    public function courses()
    {
        $settings = Cache::remember('company_info', 86400, fn() => settings::first());
        $courseTypes = CourseType::withCount([
            'instances as instance_count' => function ($query) {
                $query->where('course_instances.is_active', true);
            }
        ])
        ->where('is_active', true)
        ->orderBy('order')
        ->get();
         $featuredCourseInstances = CourseInstance::where('is_featured', true)
    ->with(['course.courseType', 'instructor'])
    ->where('is_active', true) // أو استخدم scope active()
    ->get();
        return view('Course', compact('settings', 'courseTypes','featuredCourseInstances'));
    }

    public function storeEnrollment(Request $request)
    {
        $email = $request->email ?? auth()->user()?->email;

        $rules = [
            'preferred_instance_id' => 'required|exists:course_instances,id',
            'lead_source_id' => 'required|exists:lead_sources,id',
        ];

        if (!auth()->check()) {
            $rules['full_name'] = 'required|string|max:255';
            $rules['phone'] = 'required|string|max:20';
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('leads')
                    ->where('preferred_instance_id', $request->preferred_instance_id)
                    ->whereNull('deleted_at')
            ];
        } else {
            $rules['email'] = [
                'required',
                'email',
                \Illuminate\Validation\Rule::unique('leads')
                    ->where('preferred_instance_id', $request->preferred_instance_id)
                    ->whereNull('deleted_at')
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'email.unique' => __('You have already registered for this course session.'),
            'email.required' => __('Email is required.'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $courseInstance = CourseInstance::findOrFail($request->preferred_instance_id);

        return DB::transaction(function () use ($request, $email, $courseInstance) {
            // إنشاء الليد
            $lead = Lead::create([
                'full_name' => $request->full_name ?? auth()->user()?->name,
                'phone' => $request->phone ?? auth()->user()?->student?->phone ?? null,
                'email' => $email,
                'preferred_course_id' => $courseInstance->course_id,
                'preferred_instance_id' => $courseInstance->id,
                'lead_source_id' => $request->lead_source_id,
                'status' => 'New',
                'is_active' => true,
                'created_by' => null,
                'assigned_to' => null,
            ]);

            // تحديث leads_count في lead_sources
            $leadSource = LeadSource::find($request->lead_source_id);
            if ($leadSource && $leadSource->is_trackable) {
                $leadSource->increment('leads_count');
            }

            // 🔔 جلب جميع المشرفين الذين لديهم صلاحية استلام إشعارات الليدات
            $admins = \App\Models\Admin::whereHas('roles', function ($query) {
                $query->where('name', 'Sales Manager');
            })->get();

            // إرسال الإشعار (بريد + قاعدة بيانات) لكل منهم
            foreach ($admins as $admin) {
                $admin->notify(new NewLeadCreatedNotification($lead));
            }

            return response()->json([
                'success' => true,
                'message' => __('Thank you! Your enrollment request has been received. We will contact you soon.'),
            ]);
        });
    }
}
<?php

namespace App\Http\Controllers\Admin\SalesManager\Lead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\LeadSource;
use App\Models\Course;
use App\Models\CourseInstance;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\App;
use App\Notifications\NewLeadAssignedNotification; // ⬅️ أضف هذا في أعلى الملف


class AssignedLeadsController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['assignee', 'leadSource', 'preferredCourse'])
            ->active()
            ->whereNotNull('assigned_to') // إزالة التكرار: يكفي شرط واحد
            ->orderBy('created_at', 'desc');

        // تطبيق الفلاتر
        if ($request->filled('source')) {
            $query->where('lead_source_id', $request->source);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // ✅ حساب إحصائيات الحالات الست (متوافقة مع الفلاتر الحالية)
        $statusCounts = (clone $query)
            ->select('status', \DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats = [
            'confirmed'  => $statusCounts['confirmed'] ?? 0,
            'interested' => $statusCounts['interested'] ?? 0,
            'vip'        => $statusCounts['vip'] ?? 0,
            'maybe'      => $statusCounts['maybe'] ?? 0,
            'rejected'   => $statusCounts['rejected'] ?? 0,
            'no_answer'  => $statusCounts['no_answer'] ?? 0,
        ];

        //-pagination
        $leads = $query->paginate(15);

        // جلب البيانات للقوائم المنسدلة
        $leadSources = LeadSource::active()->get();
        $admins = Admin::active()
            ->withRole('Sales-Agent') // تصحيح كتابة الدور (مهم!)
            ->get();

        return view('Admin.AdminControl.SalesManager.Assigned-Leads.index', compact(
            'leads',
            'leadSources',
            'admins',
            'stats' // تمرير المصفوفة الجديدة فقط
        ));
    }
}
<?php

namespace App\Http\Controllers\Admin\SalesManager\Lead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\LeadSource;

class UnassignedLeadsController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['assignee', 'leadSource', 'preferredCourse'])
        ->active()
        ->whereNull('assigned_to')
        ->orderBy('created_at', 'desc');


        // تطبيق الفلاتر
        if ($request->filled('source')) {
            $query->where('lead_source_id', $request->source);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('time_filter')) {
            if ($request->time_filter === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($request->time_filter === '24h') {
                $query->where('created_at', '>=', now()->subHours(24));
            }
        }

        // جلب جميع الليدات لحساب leadsData
        $allLeads = $query->get();

        // --- حساب leadsData ---
        $leadsData = $allLeads->mapWithKeys(function ($lead) {
            $priority = 'New';
            if (in_array($lead->lead_source_id, [1, 4])) { // WhatsApp = 1, Event = 4
                $priority = 'High';
            } elseif ($lead->created_at->lt(now()->subHours(24))) {
                $priority = 'Low';
            }

            return [
                $lead->id => [
                    'name' => $lead->full_name,
                    'email' => $lead->email ?? '—',
                    'program' => $lead->preferredCourse 
                        ? (app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en)
                        : '—',
                    'source' => $lead->leadSource
                        ? (app()->getLocale() == 'ar' ? $lead->leadSource->name_ar : $lead->leadSource->name_en)
                        : 'Unknown',
                    'message' => $lead->notes ?? 'No initial message',
                    'priority' => $priority
                ]
            ];
        });

        // الآن استخدم paginate للعرض
        $leads = $query->paginate(15);

        // حساب الإحصائيات
        $highPriorityCount = $leads->filter(fn($l) => in_array($l->lead_source_id, [1, 4]))->count();
        $lowPriorityCount = $leads->filter(fn($l) => $l->created_at->lt(now()->subHours(24)))->count();
        $over24hCount = $lowPriorityCount;



        $leadSources = LeadSource::active()->get();
        $admins = Admin::active()
        ->whereHas('roles.permissions', function ($query) {
            $query->where('slug', 'view_my_leads');
        })->get();

        return view('Admin.AdminControl.SalesManager.UnassignedLeads.index', compact(
            'leads', 'leadSources', 'admins',
            'highPriorityCount', 'lowPriorityCount', 'over24hCount',
            'leadsData'
        ));
    }
}
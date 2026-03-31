<?php

namespace App\Http\Controllers\Admin\SalesManager;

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
use App\Models\Admin;
use App\Models\AboutUs;
use App\Models\Partation;
use App\Models\Item as ModelsItem;
use App\Models\Blog;
use App\Models\OurServices;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
class salesmanagerController extends Controller
{
    // Dashboard
    public function index()
    {
        return view('admin.Adminsprofiles.SalesAdminprofile');
    }

    public function assignedLeads()
    {
        return view('admin.AdminControl.SalesManager.assigned-leads');
    }

    public function unassignedLeads()
    {
        return view('admin.AdminControl.SalesManager.unassigned-leads');
    }

    public function leadSources()
    {
        return view('admin.AdminControl.SalesManager.lead-sources');
    }

    // Team Management
    public function team()
    {
        return view('admin.AdminControl.SalesManager.team');
    }

    public function performance()
    {
        return view('admin.AdminControl.SalesManager.performance');
    }

    public function coaching()
    {
        return view('admin.AdminControl.SalesManager.coaching');
    }

    // Call & Interaction
    public function calls()
    {
        return view('admin.AdminControl.SalesManager.calls');
    }

    public function callScripts()
    {
        return view('admin.AdminControl.SalesManager.call-scripts');
    }

    public function callQuality()
    {
        return view('admin.AdminControl.SalesManager.call-quality');
    }

    // Decision & Escalation
    public function pendingReviews()
    {
        return view('admin.AdminControl.SalesManager.pending-reviews');
    }

    public function escalatedLeads()
    {
        return view('admin.AdminControl.SalesManager.escalated-leads');
    }

    public function admissionHandoff()
    {
        return view('admin.AdminControl.SalesManager.admission-handoff');
    }

    // Reports
    public function dailyReport()
    {
        return view('admin.AdminControl.SalesManager.daily-report');
    }

    public function weeklyReport()
    {
        return view('admin.AdminControl.SalesManager.weekly-report');
    }

    public function leadQuality()
    {
        return view('admin.AdminControl.SalesManager.lead-quality');
    }

    public function conversionFunnel()
    {
        return view('admin.AdminControl.SalesManager.conversion-funnel');
    }
}
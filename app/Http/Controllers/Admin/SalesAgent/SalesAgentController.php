<?php

namespace App\Http\Controllers\Admin\SalesAgent;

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
class SalesAgentController extends Controller
{
    public function dashboard()
    {
        return view('Admin.Adminsprofiles.SalesAgentAdminprofile');
    }

    public function MyLeads()
    {
        return view('Admin.AdminControl.SalesAgent.MyLeads');
    }
    public function NewCall()
    {
        return view('Admin.AdminControl.SalesAgent.New-Call-Follow-up');
    }
    public function CallHistory()
    {
        return view('Admin.AdminControl.SalesAgent.CallHistory');
    }
    public function ScreeningForms()
    {
        return view('Admin.AdminControl.SalesAgent.ScreeningForms');
    }
    public function HandofftoHR()
    {
        return view('Admin.AdminControl.SalesAgent.Handoff-to-HR');
    }
    public function TrainingResources()
    {
        return view('Admin.AdminControl.SalesAgent.Training-Resources');
    }
    public function PerformanceDashboard()
    {
        return view('Admin.AdminControl.SalesAgent.PerformanceDashboard');
    }
    
    
    public function assignedLeads()
    {
        return view('admin.AdminControl.SalesManager.assigned-leads');
    }
}
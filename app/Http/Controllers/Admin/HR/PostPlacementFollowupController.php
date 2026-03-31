<?php

namespace App\Http\Controllers\Admin\HR;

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
class PostPlacementFollowupController extends Controller
{

    public function index()
    {
        // يمكنك تمرير بيانات لاحقًا (مثل: $forms = ScreeningForm::active()->get())
        return view('Admin.AdminControl.HR.PostPlacementFollowup'); // ← يفتح resources/views/admin/screening-forms.blade.php
    }
}
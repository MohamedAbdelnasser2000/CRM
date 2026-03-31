<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = Instructor::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $instructors = $query->latest()->paginate(10);

        return view('Instructors.index', compact('admin', 'instructors', 'settings'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Instructors.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:instructors,email',
            'phone' => 'nullable|string|max:20',
            'bio_ar' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'hourly_rate' => 'nullable|numeric|min:0',
            'session_rate' => 'nullable|numeric|min:0',
            'bank_account' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'name', 'email', 'phone', 'bio_ar', 'bio_en',
            'hourly_rate', 'session_rate', 'bank_account', 'is_active'
        ]);

        $data['created_by'] = Auth::guard('admin')->user()->uuid;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('instructors', 'public');
            $data['avatar'] = $avatarPath;
        }

        Instructor::create($data);

        return redirect()->route('instructors.index')->with('success', __('Admin.InstructorAddedSuccessfully'));
    }

    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $instructor = Instructor::findOrFail($id);
        return view('Instructors.edit', compact('admin', 'instructor', 'settings'));
    }

    public function update(Request $request, $id)
    {
        $instructor = Instructor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:instructors,email,' . $instructor->id,
            'phone' => 'nullable|string|max:20',
            'bio_ar' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'hourly_rate' => 'nullable|numeric|min:0',
            'session_rate' => 'nullable|numeric|min:0',
            'bank_account' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'required|boolean',
            'delete_avatar' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'name', 'email', 'phone', 'bio_ar', 'bio_en',
            'hourly_rate', 'session_rate', 'bank_account', 'is_active'
        ]);

        // Handle avatar
        if ($request->has('delete_avatar') && $request->boolean('delete_avatar') && $instructor->avatar) {
            Storage::disk('public')->delete($instructor->avatar);
            $data['avatar'] = null;
        } elseif ($request->hasFile('avatar')) {
            // Delete old avatar first
            if ($instructor->avatar) {
                Storage::disk('public')->delete($instructor->avatar);
            }
            $avatarPath = $request->file('avatar')->store('instructors', 'public');
            $data['avatar'] = $avatarPath;
        }

        $instructor->update($data);

        return redirect()->route('instructors.index')->with('success', __('Admin.InstructorUpdatedSuccessfully'));
    }

    public function destroy($id)
    {
        $instructor = Instructor::findOrFail($id);

        // Delete avatar if exists
        if ($instructor->avatar) {
            Storage::disk('public')->delete($instructor->avatar);
        }

        $instructor->delete(); // soft delete

        return redirect()->route('instructors.index')->with('success', __('Admin.InstructorDeletedSuccessfully'));
    }
}
<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Models\Room;

class RoomsController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = Room::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $rooms = $query->latest()->paginate(10);
        return view('Admin.AdminControl.customer-services.Rooms.index', compact('admin', 'rooms', 'settings')); // ← اسم المجلد: Rooms
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.Rooms.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:rooms,code',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Room::create($request->only(['name', 'code', 'capacity', 'description', 'is_active']));

        return redirect()->route('Rooms.index')->with('success', 'تمت إضافة القاعة بنجاح.');
    }

    // ✅ استخدام $id بدلاً من Route Model Binding
    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $room = Room::findOrFail($id); // ← جلب السجل يدويًا
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.Rooms.edit', compact('admin', 'room', 'settings'));
    }

    // ✅ استخدام $id بدلاً من Route Model Binding
    public function update(Request $request, $id)
    {
        // جلب السجل أولًا
        $room = Room::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:rooms,code,' . $room->id,
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $room->update($request->only(['name', 'code', 'capacity', 'description', 'is_active']));

        return redirect()->route('Rooms.index')->with('success', 'تم التحديث بنجاح.');
    }

    // ✅ استخدام $id أيضًا في الحذف (لتوحيد السلوك)
    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return redirect()->route('Rooms.index')->with('success', 'تم الحذف بنجاح.');
    }
}
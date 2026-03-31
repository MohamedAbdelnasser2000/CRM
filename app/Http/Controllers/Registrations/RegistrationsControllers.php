<?php

namespace App\Http\Controllers\Registrations;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use Illuminate\Support\Str;
use App\Models\Item as ModelsItem;
use App\Models\Admin;
use App\Models\subcategory;
use App\Models\Settings;
use App\Models\Blog;
use App\Models\category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegistrationsControllers extends Controller
{
    /**
     * Display a listing of the customers.
     */
    public function index()
    {
        $customers = Customer::with(['category', 'subcategory'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $categories = category::all();
        $subcategories = subcategory::all();
        
        return view('customers.create', compact('categories', 'subcategories'));
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'username' => 'required|string|unique:customers,username',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'gender' => 'required|string|in:male,female,other',
            'categories_id' => 'nullable|exists:categories,id',
            'subcategories_id' => 'nullable|exists:subcategories,id',
            'street_name' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:50',
            'payment_method' => 'nullable|string|max:50',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $customerData = $request->except('password', 'profile_image', 'password_confirmation');
            $customerData['password'] = Hash::make($request->password);
            
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('customer_profiles', 'public');
                $customerData['profile_image'] = $imagePath;
            }

            $customer = Customer::create($customerData);

            DB::commit();
            Log::info('Customer created successfully', ['id' => $customer->id]);

            return redirect()->route('customers.show', $customer->id)
                ->with('success', 'Customer created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating customer: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error creating customer: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified customer.
     */
    public function show($id)
    {
        $customer = Customer::with(['category', 'subcategory', 'orders'])
            ->findOrFail($id);
            
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $categories = category::all();
        $subcategories = subcategory::all();
        
        return view('customers.edit', compact('customer', 'categories', 'subcategories'));
    }

    /**
     * Update customer status (activate/deactivate).
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::findOrFail($id);
            $customer->is_active = !$customer->is_active;
            
            if (!$customer->is_active) {
                $customer->password = null;
            } else {
                // إنشاء كلمة مرور عشوائية إذا تم تفعيل الحساب
                $customer->password = Hash::make(Str::random(8));
            }
            
            $customer->save();

            DB::commit();
            Log::info('Customer status updated successfully', ['id' => $id, 'is_active' => $customer->is_active]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تعديل حالة العميل بنجاح',
                    'is_active' => $customer->is_active
                ]);
            }
            
            return redirect()->back()->with('success', 'تم تعديل حالة العميل بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating customer status: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating customer status: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error updating customer status: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::findOrFail($id);
            
            // Delete profile image if exists
            if ($customer->profile_image) {
                Storage::disk('public')->delete($customer->profile_image);
            }
            
            $customer->delete();

            DB::commit();
            Log::info('Customer deleted successfully', ['id' => $id]);

            return redirect()->route('customers.index')
                ->with('success', 'Customer deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting customer: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error deleting customer: ' . $e->getMessage());
        }
    }

    /**
     * Display customer's orders.
     */
    public function orders($customerId)
    {
        $customer = Customer::with(['orders.items'])->findOrFail($customerId);
        $orders = $customer->orders()->with('items')->paginate(15);
        
        return view('customers.orders', compact('customer', 'orders'));
    }

    /**
     * Activate/Deactivate customer account.
     */
    public function toggleStatus($id)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::findOrFail($id);
            $customer->is_active = !$customer->is_active;
            $customer->save();

            DB::commit();
            Log::info('Customer status toggled successfully', ['id' => $id, 'is_active' => $customer->is_active]);

            $status = $customer->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                ->with('success', "Customer account {$status} successfully.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error toggling customer status: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error updating customer status: ' . $e->getMessage());
        }
    }

    /**
     * Show customer profile.
     */
    public function profile()
    {
        $customer = Auth::guard('customer')->user();
        
        if (!$customer) {
            return redirect()->route('login')
                ->with('error', 'Please login to view your profile.');
        }

        return view('customers.profile', compact('customer'));
    }

    /**
     * Update customer profile.
     */
    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => [
                'required',
                'email',
                Rule::unique('customers')->ignore($customer->id),
            ],
            'phone' => 'required|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $customerData = $request->all();
            
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image if exists
                if ($customer->profile_image) {
                    Storage::disk('public')->delete($customer->profile_image);
                }
                
                $imagePath = $request->file('profile_image')->store('customer_profiles', 'public');
                $customerData['profile_image'] = $imagePath;
            }

            $customer->update($customerData);

            return redirect()->route('customer.profile')
                ->with('success', 'Profile updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error updating profile: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error updating profile: ' . $e->getMessage())
                ->withInput();
        }
    } 

    
    public function createEditCustomer(Request $request)
    { 
        $currentLocale = LaravelLocalization::getCurrentLocale();

        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $searchQuery = $request->input('search');

        $customers = Customer::with('subcategory')
            ->search($searchQuery)
            ->paginate(15);

        return view('AdminManageCastomers.EditCustomer', compact('customers', 'admin', 'searchQuery'));
    } 
}
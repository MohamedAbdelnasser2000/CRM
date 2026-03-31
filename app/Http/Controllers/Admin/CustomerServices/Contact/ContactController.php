<?php
 
namespace App\Http\Controllers\Admin\CustomerServices\Contact;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
        $contacts = Contact::with(['assignedTo'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(15);
                    
        return view('Admin.massage.ShowAllMassage', compact('contacts', 'admin'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'required|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'nullable|string',
        ]);

        // Rate limiting to prevent spam
        if (RateLimiter::tooManyAttempts('contact-form:'.$request->ip(), 3)) {
            return redirect()->back()->with('error', 'Too many attempts. Please try again later.');
        }

        try {
            $contact = Contact::create([
                ...$validated,
                'ip_address' => $request->ip(),
                'status' => 'pending'
            ]);

            RateLimiter::hit('contact-form:'.$request->ip(), 10); // 1 minute cooldown

            Log::info('New contact message received', ['contact_id' => $contact->id, 'ip' => $request->ip()]);

            return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح وسنتواصل معك قريباً.');
        } catch (\Exception $e) {
            Log::error('Contact submission failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء إرسال الرسالة.');
        }
    }

    public function show(Contact $contact)
    {
        if ($contact->status === 'pending') {
            $contact->update([
                'status' => 'read',
                'read_at' => now()
            ]);
        }
        
        return view('admin.contacts.show', compact('contact'));
    }

    // app/Http/Controllers/ContactController.php
    public function updateStatus(Request $request, Contact $message)
    {
        //$this->authorize('update', $message);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,read,replied'
        ]);

        $updateData = ['status' => $validated['status']];
        
        if ($validated['status'] === 'read') {
            $updateData['read_at'] = now();
        } 
        elseif ($validated['status'] === 'replied') {
            $updateData['replied_at'] = now();
            $updateData['assigned_to'] = auth('admin')->id();
        }
        elseif ($validated['status'] === 'pending') {
            $updateData['read_at'] = null;
            $updateData['replied_at'] = null;
            $updateData['assigned_to'] = null;
        }

        $message->update($updateData);

        return back()->with('success', __('Message status updated successfully'));
    }

    public function destroy(Contact $contact)
    {
        // Authorization check - manual check
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            $contact->delete();

            DB::commit();
            Log::info('Contact message deleted successfully', ['id' => $contact->id, 'admin_id' => $admin->id]);

            return response()->json(['success' => 'تم حذف الرسالة بنجاح']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting contact: ' . $e->getMessage());
            return response()->json(['error' => 'حدث خطأ أثناء الحذف'], 500);
        }
    }

    public function assign(Request $request, Contact $contact)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id'
        ]);

        // Authorization check - manual check
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            $contact->update(['assigned_to' => $request->admin_id]);

            DB::commit();
            Log::info('Contact message assigned successfully', ['contact_id' => $contact->id, 'admin_id' => $request->admin_id, 'assigned_by' => $admin->id]);

            return back()->with('success', 'تم تعيين المسؤول بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error assigning contact: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء التعيين');
        }
    }
}
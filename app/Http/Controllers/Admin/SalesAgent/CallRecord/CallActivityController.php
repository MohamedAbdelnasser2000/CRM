<?php

namespace App\Http\Controllers\Admin\SalesAgent\CallRecord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\CallActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CallActivityController extends Controller
{
    /**
     * إنشاء نشاط جديد
     */
    public function store(Request $request, Lead $lead)
    {
        $validator = Validator::make($request->all(), [
            'activity_type' => 'required|in:whatsapp,email,meeting,note,call',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,wav',
            'scheduled_at' => 'nullable|date|after_or_equal:now',
            'priority' => 'nullable|in:low,medium,high',
            'assigned_script_id' => 'nullable|exists:call_scripts,id',
        ], [
            'activity_type.required' => __('يرجى اختيار نوع النشاط.'),
            'subject.required' => __('يرجى إدخال عنوان النشاط.'),
            'description.required' => __('يرجى إدخال وصف النشاط.'),
            'attachment.max' => __('حجم الملف يجب أن يكون أقل من 10 ميجابايت.'),
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            $currentUser = Auth::guard('admin')->user();
            
            // التحقق من الصلاحية
            if ($lead->assigned_to !== $currentUser->uuid && !$currentUser->hasRole('Sales Manager')) {
                abort(403, __('You are not authorized to create activities for this lead.'));
            }
            
            // رفع المرفق
            $attachmentUrl = null;
            if ($request->hasFile('attachment')) {
                $attachmentUrl = $this->uploadAttachment($request->file('attachment'));
            }
            
            // تحديد الحالة
            $status = $request->scheduled_at ? 'pending' : 'completed';
            
            // إنشاء النشاط
            $activity = CallActivity::create([
                'id' => Str::uuid(),
                'lead_id' => $lead->id,
                'admin_id' => $currentUser->uuid,
                'call_record_id' => $request->call_record_id,
                'activity_type' => $request->activity_type,
                'subject' => $request->subject,
                'description' => $request->description,
                'attachment_url' => $attachmentUrl,
                'scheduled_at' => $request->scheduled_at,
                'status' => $status,
                'priority' => $request->priority ?? 'medium',
            ]);
            
            // إذا تم تحديد سكريبت لهذا النشاط
            if ($request->filled('assigned_script_id')) {
                // تسجيل السكريبت في سجل الليد
                $lead->assignNextScript(
                    $request->assigned_script_id,
                    $currentUser->uuid,
                    $request->description,
                    'agent_assigned'
                );
            }
            
            // تحديث الليد إذا كان نشاط مكالمة
            if ($request->activity_type === 'call' && !$request->scheduled_at) {
                $lead->update([
                    'last_contacted_at' => now(),
                    'last_contacted_by' => $currentUser->uuid,
                ]);
            }
            
            // إرسال إشعار إذا كان نشاط مجدول
            if ($request->scheduled_at) {
                $this->scheduleNotification($lead, $activity);
            }
            
            return back()->with('success', __('تم إنشاء النشاط بنجاح.'));
        } catch (\Exception $e) {
            Log::error('Error creating activity:', [
                'lead_id' => $lead->id ?? 'null',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return back()->with('error', __('حدث خطأ أثناء إنشاء النشاط. يرجى المحاولة مرة أخرى.'));
        }
    }

    /**
     * تحديث نشاط
     */
    public function update(Request $request, CallActivity $activity)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:2000',
            'attachment' => 'nullable|file|max:10240',
            'scheduled_at' => 'nullable|date|after_or_equal:now',
            'status' => 'sometimes|in:completed,pending,cancelled',
            'assigned_script_id' => 'nullable|exists:call_scripts,id',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            $currentUser = Auth::guard('admin')->user();
            
            // التحقق من الصلاحية
            if ($activity->admin_id !== $currentUser->uuid && !$currentUser->hasRole('Sales Manager')) {
                abort(403);
            }
            
            // حذف المرفق القديم إذا تم تحميل جديد
            if ($request->hasFile('attachment')) {
                if ($activity->attachment_url) {
                    $oldPath = str_replace('/storage/', 'public/', $activity->attachment_url);
                    if (Storage::exists($oldPath)) {
                        Storage::delete($oldPath);
                    }
                }
                $activity->attachment_url = $this->uploadAttachment($request->file('attachment'));
            }
            
            $activity->update($request->only([
                'subject', 'description', 'scheduled_at', 'status'
            ]));
            
            // إذا تم تحديد سكريبت جديد
            if ($request->filled('assigned_script_id')) {
                $lead = $activity->lead;
                $lead->assignNextScript(
                    $request->assigned_script_id,
                    $currentUser->uuid,
                    $request->description,
                    'agent_assigned'
                );
            }
            
            return back()->with('success', __('تم تحديث النشاط بنجاح.'));
        } catch (\Exception $e) {
            Log::error('Error updating activity:', [
                'activity_id' => $activity->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('حدث خطأ أثناء تحديث النشاط.'));
        }
    }

    /**
     * حذف نشاط
     */
    public function destroy(CallActivity $activity)
    {
        try {
            $currentUser = Auth::guard('admin')->user();
            
            // التحقق من الصلاحية
            if ($activity->admin_id !== $currentUser->uuid && !$currentUser->hasRole('Sales Manager')) {
                abort(403);
            }
            
            // حذف المرفق
            if ($activity->attachment_url) {
                $filePath = str_replace('/storage/', 'public/', $activity->attachment_url);
                if (Storage::exists($filePath)) {
                    Storage::delete($filePath);
                }
            }
            
            $activity->delete();
            
            return back()->with('success', __('تم حذف النشاط بنجاح.'));
        } catch (\Exception $e) {
            Log::error('Error deleting activity:', [
                'activity_id' => $activity->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('حدث خطأ أثناء حذف النشاط.'));
        }
    }

    /**
     * وضع علامة كمكتمل
     */
    public function markAsCompleted(CallActivity $activity)
    {
        try {
            $currentUser = Auth::guard('admin')->user();
            
            if ($activity->admin_id !== $currentUser->uuid && !$currentUser->hasRole('Sales Manager')) {
                abort(403);
            }
            
            $activity->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
            
            // تحديث الليد
            if ($activity->lead) {
                $activity->lead->update([
                    'last_contacted_at' => now(),
                    'last_contacted_by' => $currentUser->uuid,
                ]);
            }
            
            return back()->with('success', __('تم وضع علامة على النشاط كمكتمل.'));
        } catch (\Exception $e) {
            Log::error('Error marking activity as completed:', [
                'activity_id' => $activity->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('حدث خطأ أثناء تحديث النشاط.'));
        }
    }

    /**
     * وضع علامة كملغى
     */
    public function markAsCancelled(Request $request, CallActivity $activity)
    {
        try {
            $currentUser = Auth::guard('admin')->user();
            
            if ($activity->admin_id !== $currentUser->uuid && !$currentUser->hasRole('Sales Manager')) {
                abort(403);
            }
            
            $activity->update([
                'status' => 'cancelled',
                'cancellation_reason' => $request->cancellation_reason,
                'cancelled_at' => now()
            ]);
            
            return back()->with('success', __('تم إلغاء النشاط بنجاح.'));
        } catch (\Exception $e) {
            Log::error('Error marking activity as cancelled:', [
                'activity_id' => $activity->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('حدث خطأ أثناء إلغاء النشاط.'));
        }
    }

    // ==================== Helper Methods ====================
    /**
     * رفع المرفق
     */
    private function uploadAttachment($file)
    {
        try {
            $ext = $file->getClientOriginalExtension();
            $filename = 'activity_' . time() . '_' . Str::random(8) . '.' . $ext;
            $path = $file->storeAs('call-activities/' . now()->format('Y/m/d'), $filename, 'public');
            return Storage::url($path);
        } catch (\Exception $e) {
            Log::error('Attachment upload failed:', [
                'error' => $e->getMessage()
            ]);
            throw new \Exception(__('Failed to upload attachment.'));
        }
    }

    /**
     * جدولة إشعار
    */
    private function scheduleNotification($lead, $activity)
    {
        if (!$activity->scheduled_at) {
            return;
        }

        try {
            // إرسال تذكير قبل ساعة من الموعد
            $reminderTime = $activity->scheduled_at->copy()->subHour();
            
            // التأكد من أن وقت التذكير في المستقبل
            if ($reminderTime->isFuture()) {
                dispatch(new \App\Jobs\SendActivityReminder($activity))
                    ->delay($reminderTime);
                
                \Log::info('Activity reminder scheduled', [
                    'activity_id' => $activity->id,
                    'scheduled_at' => $activity->scheduled_at->toIso8601String(),
                    'reminder_at' => $reminderTime->toIso8601String(),
                    'delay_seconds' => $reminderTime->diffInSeconds(now()),
                ]);
            } else {
                // إذا كان الوقت في الماضي، أرسل الإشعار فوراً
                \Log::warning('Activity scheduled in past, sending reminder immediately', [
                    'activity_id' => $activity->id,
                    'scheduled_at' => $activity->scheduled_at->toIso8601String(),
                ]);
                
                dispatch(new \App\Jobs\SendActivityReminder($activity));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to schedule activity reminder', [
                'activity_id' => $activity->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
    /**
     * جدولة إشعارات متعددة
     */
    private function scheduleMultipleNotifications($lead, $activity)
    {
        if (!$activity->scheduled_at) {
            return;
        }

        // التذكير الأول: قبل 24 ساعة
        $reminder24h = $activity->scheduled_at->copy()->subHours(24);
        if ($reminder24h->isFuture()) {
            dispatch(new \App\Jobs\SendActivityReminder($activity))
                ->delay($reminder24h);
        }

        // التذكير الثاني: قبل ساعة
        $reminder1h = $activity->scheduled_at->copy()->subHour();
        if ($reminder1h->isFuture()) {
            dispatch(new \App\Jobs\SendActivityReminder($activity))
                ->delay($reminder1h);
        }

        // التذكير الثالث: قبل 15 دقيقة
        $reminder15m = $activity->scheduled_at->copy()->subMinutes(15);
        if ($reminder15m->isFuture()) {
            dispatch(new \App\Jobs\SendActivityReminder($activity))
                ->delay($reminder15m);
        }
    }
}
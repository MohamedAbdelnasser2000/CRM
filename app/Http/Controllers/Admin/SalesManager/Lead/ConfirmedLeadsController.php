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
use App\Models\Student;
use App\Notifications\LeadConvertedToStudentNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

     

class ConfirmedLeadsController extends Controller
{ 
 
    /**
     * عرض الليدات المؤكدة فقط
     */
    public function index(Request $request)
    {
        $query = Lead::with(['assignee', 'leadSource', 'preferredCourse', 'student'])
            ->active()
            ->where('status', 'confirmed')
            ->orderBy('created_at', 'desc');

        // تصفية حسب المصدر
        if ($request->filled('source')) {
            $query->where('lead_source_id', $request->source);
        }

        // تصفية حسب الوكيل
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // بحث
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // حساب الإحصائيات
        $totalConfirmed = (clone $query)->count();
        $convertedCount = (clone $query)->whereHas('student')->count();
        $pendingConversion = $totalConfirmed - $convertedCount;

        // Pagination
        $leads = $query->paginate(15);

        // جلب البيانات للقوائم المنسدلة
        $leadSources = LeadSource::active()->get();
        $admins = Admin::active()
            ->withRole('Sales-Agent')
            ->get();

        return view('Admin.AdminControl.SalesManager.Confirmed-Leads.index', compact(
            'leads',
            'leadSources',
            'admins',
            'totalConfirmed',
            'convertedCount',
            'pendingConversion'
        ));
    }
 
    /**
     * تحويل مجموعة من الليدات إلى طلاب
     */
    public function bulkConvertToStudent(Request $request)
    {
        $request->validate([
            'lead_ids' => 'required|array|min:1',
            'lead_ids.*' => 'exists:leads,id',
        ]);

        DB::beginTransaction();
        
        try {
            $convertedCount = 0;
            $errors = [];

            foreach ($request->lead_ids as $leadId) {
                try {
                    $lead = Lead::with('student')->findOrFail($leadId);

                    if ($lead->status !== 'confirmed') {
                        $errors[] = __('SalesManager.LeadNotConfirmed', ['lead_id' => $leadId]);
                        continue;
                    }

                    if ($lead->student) {
                        $errors[] = __('SalesManager.LeadAlreadyConverted', ['lead_id' => $leadId]);
                        continue;
                    }

                    $student = $lead->convertToStudentbysalesmanger();
                    
                    // إرسال الإشعار
                    $this->sendConversionNotification($lead, $student);
                    
                    $convertedCount++;

                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }

            DB::commit();

            $message = __('SalesManager.BulkConversionCompleted', [
                'count' => $convertedCount,
                'total' => count($request->lead_ids)
            ]);

            if (!empty($errors)) {
                return back()->with([
                    'success' => $message,
                    'warnings' => $errors
                ]);
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    /**
     * تحويل الليد إلى طالب
     */ 
    public function convertToStudent($leadId)
    {
        // 🟢 STEP 0: بداية الدالة
        $traceId = uniqid('trace_');
        \Log::emergency("🔥 [TRACE:$traceId] STEP 0: convertToStudent STARTED", [
            'lead_id_param' => $leadId,
            'request_all' => request()->all(),
            'request_headers' => request()->headers->all(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        try {
            // 🟢 STEP 1: جلب الليد
            \Log::info("[TRACE:$traceId] STEP 1: Fetching Lead from DB", ['lead_id' => $leadId]);
            $lead = Lead::with('student', 'leadSource')->findOrFail($leadId);
            \Log::info("[TRACE:$traceId] STEP 1.1: Lead found", [
                'lead_status' => $lead->status,
                'has_student' => $lead->student ? true : false,
                'lead_source_id' => $lead->lead_source_id
            ]);

            // 🟢 STEP 2: التحقق من الحالة
            \Log::info("[TRACE:$traceId] STEP 2: Validating lead status");
            if ($lead->status !== 'confirmed') {
                \Log::warning("[TRACE:$traceId] STEP 2 FAILED: Lead status is not confirmed", ['current_status' => $lead->status]);
                return back()->with('error', __('SalesManager.LeadMustBeConfirmed'));
            }
            \Log::info("[TRACE:$traceId] STEP 2.1: Status validation passed");

            if ($lead->student) {
                \Log::warning("[TRACE:$traceId] STEP 2.2 FAILED: Lead already has student", ['student_id' => $lead->student->id]);
                return back()->with('error', __('SalesManager.LeadAlreadyConverted'));
            }
            \Log::info("[TRACE:$traceId] STEP 2.2: Student check passed");

            // 🟢 STEP 3: بدء المعاملة
            \Log::info("[TRACE:$traceId] STEP 3: Starting DB Transaction");
            DB::beginTransaction();
            \Log::info("[TRACE:$traceId] STEP 3.1: Transaction begun");

            try {
                // 🟢 STEP 4: توليد رقم الطالب
                \Log::info("[TRACE:$traceId] STEP 4: Generating unique student ID");
                $studentIdNumber = $this->generateUniqueStudentId();
                \Log::info("[TRACE:$traceId] STEP 4.1: Generated ID", ['student_id_number' => $studentIdNumber]);

                // 🟢 STEP 5: إنشاء الطالب
                \Log::info("[TRACE:$traceId] STEP 5: Creating Student record", [
                    'lead_id' => $lead->id,
                    'university' => $lead->university,
                    'faculty' => $lead->faculty,
                    'academic_year' => $lead->academic_year,
                    'is_active' => 1
                ]);
                
                $student = Student::create([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'lead_id' => $lead->id,
                    'university' => $lead->university,
                    'faculty' => $lead->faculty,
                    'academic_year' => $lead->academic_year,
                    'student_id_number' => $studentIdNumber,
                    'is_active' => 1,
                ]);
                
                \Log::info("[TRACE:$traceId] STEP 5.1: Student CREATED successfully", [
                    'student_id' => $student->id,
                    'student_db_id' => $student->getKey()
                ]);

                // 🟢 STEP 6: تحديث الليد
                \Log::info("[TRACE:$traceId] STEP 6: Updating Lead record", [
                    'new_status' => 'converted',
                    'new_is_active' => false
                ]);
                
                $leadUpdateResult = $lead->update([
                    'status' => 'converted',
                    'is_active' => false,
                ]);
                
                \Log::info("[TRACE:$traceId] STEP 6.1: Lead update result", [
                    'update_returned' => $leadUpdateResult,
                    'lead_status_now' => $lead->status,
                    'lead_is_active_now' => $lead->is_active
                ]);

                // 🟢 STEP 7: زيادة عداد المصدر
                if ($lead->lead_source_id) {
                    \Log::info("[TRACE:$traceId] STEP 7: Incrementing LeadSource counter", [
                        'lead_source_id' => $lead->lead_source_id
                    ]);
                    
                    $incrementResult = LeadSource::where('id', $lead->lead_source_id)
                        ->increment('converted_count', 1);
                    
                    \Log::info("[TRACE:$traceId] STEP 7.1: Increment result", [
                        'increment_returned' => $incrementResult,
                        'new_count' => LeadSource::find($lead->lead_source_id)?->converted_count
                    ]);
                } else {
                    \Log::warning("[TRACE:$traceId] STEP 7 SKIPPED: No lead_source_id");
                }

                // 🟢 STEP 8: إرسال الإشعار
                \Log::info("[TRACE:$traceId] STEP 8: Sending notification");
                try {
                    $this->sendConversionNotification($lead, $student);
                    \Log::info("[TRACE:$traceId] STEP 8.1: Notification sent");
                } catch (\Exception $notifyEx) {
                    \Log::error("[TRACE:$traceId] STEP 8 FAILED: Notification error", [
                        'error' => $notifyEx->getMessage()
                    ]);
                    // لا نوقف العملية بسبب الإشعار
                }

                // 🟢 STEP 9: Commit المعاملة
                \Log::info("[TRACE:$traceId] STEP 9: Calling DB::commit()");
                DB::commit();
                \Log::emergency("✅ [TRACE:$traceId] STEP 9.1: TRANSACTION COMMITTED SUCCESSFULLY 🎉", [
                    'student_id' => $student->id,
                    'lead_id' => $lead->id,
                    'student_id_number' => $studentIdNumber
                ]);

                \Log::info("[TRACE:$traceId] STEP 10: Returning success response");
                return back()->with('success', __('SalesManager.LeadConvertedSuccessfully', [
                    'student_id' => $student->id,
                    'student_number' => $studentIdNumber
                ]));

            } catch (\Exception $innerEx) {
                // 🟢 STEP X: خطأ داخل المعاملة -> Rollback
                \Log::emergency("❌ [TRACE:$traceId] STEP X: INNER EXCEPTION - ROLLBACK TRIGGERED", [
                    'error' => $innerEx->getMessage(),
                    'trace' => $innerEx->getTraceAsString(),
                    'line' => $innerEx->getLine(),
                    'file' => $innerEx->getFile()
                ]);
                DB::rollBack();
                \Log::info("[TRACE:$traceId] STEP X.1: Rollback executed");
                throw $innerEx;
            }

        } catch (\Exception $e) {
            // 🟢 STEP Y: خطأ عام
            \Log::emergency("❌ [TRACE:$traceId] STEP Y: OUTER EXCEPTION", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return back()->with('error', __('SalesManager.ConversionFailed') . ': ' . $e->getMessage());
        }
    }

    /**
     * ✅ Logging inside helper function
     */
    private function generateUniqueStudentId($length = 6)
    {
        $attempts = 0;
        do {
            $attempts++;
            $studentIdNumber = str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
            \Log::debug("🔍 Generating ID attempt #$attempts: $studentIdNumber");
            
            $exists = Student::where('student_id_number', $studentIdNumber)->exists();
            \Log::debug("🔍 ID exists check: " . ($exists ? 'YES' : 'NO'));
            
            if ($attempts > 10) {
                \Log::warning("⚠️ Too many attempts to generate unique ID");
                break;
            }
        } while ($exists);
        
        return $studentIdNumber;
    }
}
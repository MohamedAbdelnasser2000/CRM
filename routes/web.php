<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\SuperAdmin;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\Admin\OurTeamController;
use App\Http\Controllers\Admin\HR\HrController;
use App\Http\Controllers\Admin\HR\ScreeningFormController;
use App\Http\Controllers\Admin\HR\EligibilityRulesController;
use App\Http\Controllers\Admin\HR\AgentTrainingController;
use App\Http\Controllers\Admin\HR\ScheduleAssessmentsController;
use App\Http\Controllers\Admin\HR\LiveTestsController;
use App\Http\Controllers\Admin\HR\ReviewDecisionsController;
use App\Http\Controllers\Admin\HR\WaitlistManagementController;
use App\Http\Controllers\Admin\HR\WellbeingCheckinsController;
use App\Http\Controllers\Admin\HR\InterventionRequestsController;
use App\Http\Controllers\Admin\HR\AttendanceMonitoringController;
use App\Http\Controllers\Admin\HR\StudentSupportLogController;
use App\Http\Controllers\Admin\HR\MockInterviewsController;
use App\Http\Controllers\Admin\HR\CVReviewFeedbackController;
use App\Http\Controllers\Admin\HR\JobOpportunitiesController;
use App\Http\Controllers\Admin\HR\PostPlacementFollowupController;
use App\Http\Controllers\Admin\HR\EnskipaDepartments\DepartmentsTeamsController;
use App\Http\Controllers\Admin\HR\EnskipaStaff\StaffController;
use App\Http\Controllers\Admin\HR\EnskipaAdmins\AdminsController;
use App\Http\Controllers\Admin\HR\EnskipaPermission\PermissionController;
use App\Http\Controllers\Admin\HR\EnskipaRoles\RolesController;
use App\Http\Controllers\Admin\HR\AttendancePolicies\AttendancePoliciesController;
use App\Http\Controllers\Admin\HR\PolicyAssignment\PolicyAssignmentController;
use App\Http\Controllers\Admin\HR\LeaveType\LeaveTypeController;
use App\Http\Controllers\Admin\HR\LeaveBalance\LeaveBalanceController;
use App\Http\Controllers\Admin\HR\LeaveRequest\LeaveRequestController;
use App\Http\Controllers\Admin\HR\Reception\AttendanceController;
use App\Http\Controllers\Admin\HR\Payroll\SalaryStructureController;
use App\Http\Controllers\Admin\HR\Payroll\PayrollCycleController;
use App\Http\Controllers\Admin\HR\Payroll\PayslipController;
use App\Http\Controllers\Admin\HR\Payroll\SalaryDeductionController;
use App\Http\Controllers\Admin\HR\Payroll\SalaryBonusController;
use App\Http\Controllers\Admin\HR\Payroll\SalaryPaymentController;
use App\Http\Controllers\Admin\HR\MasterData\HolidayController;
use App\Http\Controllers\Admin\HR\Attendance\OvertimeController;
use App\Http\Controllers\Admin\HR\Attendance\AttendancePermissionController;
USE App\Http\Controllers\Admin\HR\Attendance\StaffQrController;
use App\Http\Controllers\Admin\HR\Reports\HrReportsController;

use App\Http\Controllers\Admin\HR\Attendance\AttendanceLogController;

use App\Http\Controllers\Admin\HR\InstructorsController;
use App\Http\Controllers\Admin\HR\StaffManagementController;
use App\Http\Controllers\Admin\HR\StaffAttendanceController;
use App\Http\Controllers\Admin\HR\LeaveRequestsController;
use App\Http\Controllers\Admin\HR\PerformanceReviewsController;
use App\Http\Controllers\Admin\HR\InternalComplaintsController;
use App\Http\Controllers\Admin\HR\InternalTrainingController;
use App\Http\Controllers\Admin\HR\PlacementReportsController;
use App\Http\Controllers\Admin\HR\StudentRetentionRateController;
use App\Http\Controllers\Admin\HR\AgentLeadQualityController;
use App\Exports\StaffTemplateExport;
use App\Http\Controllers\Admin\SalesManager\salesmanagerController as SalesManagerController;
use App\Http\Controllers\Admin\SalesManager\LeadSources\LeadSourcesController;
use App\Http\Controllers\Admin\SalesManager\Lead\LeadController;
use App\Http\Controllers\Admin\SalesManager\Lead\AssignedLeadsController;
use App\Http\Controllers\Admin\SalesManager\Lead\UnassignedLeadsController;
use App\Http\Controllers\Admin\SalesManager\Lead\ConfirmedLeadsController;
use App\Http\Controllers\Admin\SalesManager\Team\TeamController;
use App\Http\Controllers\Admin\SalesManager\CallScript\CallScriptController;
use App\Http\Controllers\Admin\SalesManager\CallReview\CallReviewController;
use App\Http\Controllers\Admin\SalesManager\Performance\SalesAgentPerformanceController;
use App\Http\Controllers\Admin\SalesAgent\SalesAgentController;
use App\Http\Controllers\Admin\SalesAgent\SalseAgentLeads\MyLeadsController;
use App\Http\Controllers\Admin\SalesAgent\CallRecord\CallRecordController;
use App\Http\Controllers\Admin\SalesAgent\CallRecord\CallActivityController;
use App\Http\Controllers\Admin\Accounting\AccountingController;
use App\Http\Controllers\Admin\Accounting\leadsEnrollment\EnrollmentController;
use App\Http\Controllers\Admin\Accounting\leadsEnrollment\EnrollmentFinancialPlanController;
use App\Http\Controllers\Admin\Accounting\leadsEnrollment\FinancialAssessmentController;
use App\Http\Controllers\Admin\Accounting\leadsEnrollment\PaymentPolicyController;
use App\Http\Controllers\Admin\Accounting\LeadPaymentPolicy\LeadPaymentPolicyController;
use App\Http\Controllers\Admin\Accounting\Wallets\WalletsController;
use App\Http\Controllers\Admin\Accounting\Transferredfunds\TransferredfundsController;
use App\Http\Controllers\Admin\CustomerServices\Students\leadstostudentsController;
use App\Http\Controllers\Admin\CustomerServices\Students\studentsController;
use App\Http\Controllers\Admin\CustomerServices\Assignedcustomerservicesagent\AssignedCustoomerservicesAgentController;
use App\Http\Controllers\Admin\CustomerServices\StudentInstallmentPayment\StudentInstallmentPaymentController;
use App\Http\Controllers\Admin\CustomerServices\StudentFinancialProfile\StudentFinancialProfileController;
use App\Http\Controllers\Admin\CustomerServices\PaymentAssistanceRequest\PaymentAssistanceRequestController;
use App\Http\Controllers\Admin\CustomerServices\PaymentReminder\PaymentReminderController;
use App\Http\Controllers\Admin\CustomerServices\PaymentReceiptEmail\PaymentReceiptEmailController;
use App\Http\Controllers\Admin\CustomerServices\CustomerServicesController;
use App\Http\Controllers\Admin\CustomerServices\AboutUs\AboutUsController;
use App\Http\Controllers\Admin\CustomerServices\AboutUs\AboutTitelsController;
use App\Http\Controllers\Admin\CustomerServices\Ourmission\OurMissionController;
use App\Http\Controllers\Admin\CustomerServices\Ourmission\OurMissionTitelsController;
use App\Http\Controllers\Admin\CustomerServices\Ourvision\OurvisionController;
use App\Http\Controllers\Admin\CustomerServices\Ourvision\OurvisionTitelsController;
use App\Http\Controllers\Admin\CustomerServices\settings\settingsController;
use App\Http\Controllers\Admin\CustomerServices\Courses\CoursesTypesController;
use App\Http\Controllers\Admin\CustomerServices\Courses\RoomsController;
use App\Http\Controllers\Admin\CustomerServices\Courses\ProgramStageController as ProgramStageController;
use App\Http\Controllers\Admin\CustomerServices\Courses\CourseProgramController;
use App\Http\Controllers\Admin\CustomerServices\Courses\CourseController;
use App\Http\Controllers\Admin\CustomerServices\Courses\InstructorController;
use App\Http\Controllers\Admin\CustomerServices\Courses\CourseInstanceController;
use App\Http\Controllers\Admin\CustomerServices\Courses\LectureController;
use App\Http\Controllers\Admin\CustomerServices\Customer\CustomerControllers;
use App\Http\Controllers\Admin\CustomerServices\Blogs\BlogsController;
use App\Http\Controllers\Admin\CustomerServices\OurServices\OurServicesController;
use App\Http\Controllers\Admin\CustomerServices\Contact\ContactController;
use App\Http\Controllers\Admin\CustomerServices\Banner\BannerController;
use App\Http\Controllers\Admin\CustomerServices\CourseCompletionCertificate\CourseCompletionCertificateController;
use App\Http\Controllers\Admin\CustomerServices\Courses\EnrollmentController as CoursesEnrollmentController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes — ALL routes under /{locale} (Frontend + Admin)
|--------------------------------------------------------------------------
*/
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'web',
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath'
    ]
], function () {

    // === مسارات تقنية — لا تتطلب صلاحيات
    Route::get('/clear-cache', function () {
        Artisan::call('optimize:clear');
        return "✅ Cache Cleared Successfully!";
    });

    Route::get('/test-notifications', function () {
        return view('test', [
            'message' => 'Middleware يعمل بشكل صحيح!'
        ]);
    })->middleware('auth:admin');

    Route::get('/test-auth', function () {
        if (auth('admin')->check()) {
            return "✅ Logged in as: " . auth('admin')->user()->name;
        }
        return "❌ Not logged in";
    })->name('test.auth');

    Route::get('/test-admin-session', function () {
        if (auth('admin')->check()) {
            return "✅ Admin logged in: " . auth('admin')->user()->name;
        }
        return "❌ Admin NOT logged in";
    })->middleware('auth:admin');

    Route::get('/test-notification', function () {
        $admin = \App\Models\Admin::find(1);
        $enrollment = \App\Models\Enrollment::first();
        $admin->notify(new \App\Notifications\NewEnrollmentNotification($enrollment));
        return '✅ Notification sent! Check DB or log.';
    });

    // === مسارات تسجيل الدخول
    Route::get('/Adminloginpage', [SuperAdmin::class, 'index'])->name('admin.login');
    Route::post('/Adminloginpage', [SuperAdmin::class, 'Adminlogin'])->name('admin.login.submit');

    // === ✅ مسارات لوحة التحكم (يجب أن تكون قبل مسارات الزوار العامة!)
    Route::middleware(['auth:admin'])->group(function () {

        // ❗ هذه المسارات لا تحتاج RBAC (مطلوبة للجميع بعد الدخول)
        Route::get('/profile', [SuperAdmin::class, 'showAdminProfile'])->name('admin.profile.show');
        Route::post('/logout', [SuperAdmin::class, 'logout'])->name('logout');

        Route::get('/admin/notifications', function () {
            $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
            $admin = auth('admin')->user();
            $notifications = auth('admin')->user()
                ->notifications()
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            auth('admin')->user()->unreadNotifications->markAsRead();
            return view('admin.notifications.index', compact('notifications', 'settings', 'admin'));
        })->name('admin.notifications.index');

        // Profile Management
        Route::prefix('profile')->middleware(['check.permission:view_admins'])->group(function () {
            Route::get('/create', [SuperAdmin::class, 'createAdmin'])->name('create')
                ->middleware('check.permission:create_admin');
            Route::post('/', [SuperAdmin::class, 'storeAdmin'])->name('store')
                ->middleware('check.permission:create_admin');
            Route::get('/edit', [SuperAdmin::class, 'createEditAdmin'])->name('edit');
            Route::get('/update/{uuid}', [SuperAdmin::class, 'OtherAdmin'])->name('update')
                ->middleware('check.permission:edit_admin');
            Route::put('/update/{uuid}', [SuperAdmin::class, 'updateOtherAdmin'])->name('update-profile')
                ->middleware('check.permission:edit_admin');
            Route::delete('/edit/{uuid}', [SuperAdmin::class, 'destroy'])->name('destroy')
                ->middleware('check.permission:delete_admin');
            Route::get('/{admin:uuid}/editYourProfile', [SuperAdmin::class, 'editAdminProfile'])->name('edit-your-profile')
                ->middleware('check.permission:edit_admin_profiles');
            Route::put('/{admin:uuid}', [SuperAdmin::class, 'updateAdminProfile'])->name('update-your-profile')
                ->middleware('check.permission:edit_admin_profiles');
        });

        // Banners
        Route::prefix('banners')->middleware(['check.permission:view_banners'])->group(function () {
            Route::get('/', [BannerController::class, 'index'])->name('banners.index');
            Route::get('/create', [BannerController::class, 'create'])->name('banners.create')
                ->middleware('check.permission:create_banner');
            Route::post('/', [BannerController::class, 'store'])->name('banners.store')
                ->middleware('check.permission:create_banner');
            Route::get('/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit')
                ->middleware('check.permission:edit_banner');
            Route::put('/{banner}', [BannerController::class, 'update'])->name('banners.update')
                ->middleware('check.permission:edit_banner');
            Route::delete('/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy')
                ->middleware('check.permission:delete_banner');
        });

        // Blogs
        Route::prefix('blogs')->middleware(['check.permission:view_blogs'])->group(function () {
            Route::get('/', [BlogsController::class, 'adminIndex'])->name('blogs.index');
            Route::get('/create', [BlogsController::class, 'create'])->name('blogs.create')
                ->middleware('check.permission:create_blog');
            Route::post('/', [BlogsController::class, 'store'])->name('blogs.store')
                ->middleware('check.permission:create_blog');
            Route::get('/edit', [BlogsController::class, 'createEditBlog'])->name('blogs.edit');
            Route::get('/{id}', [BlogsController::class, 'edit'])->name('blogs.edit-item')
                ->middleware('check.permission:edit_blog');
            Route::put('/{id}', [BlogsController::class, 'update'])->name('blogs.update')
                ->middleware('check.permission:edit_blog');
            Route::delete('/{id}', [BlogsController::class, 'destroy'])->name('blogs.destroy')
                ->middleware('check.permission:delete_blog');
        });
// ═══════════════════════════════════════════════════════════
// 🎯 HR Dashboard Routes - المجموعة الرئيسية
// ═══════════════════════════════════════════════════════════
Route::prefix('HRdashboard')
    ->middleware(['auth:admin'])
    ->name('HR.manager.')
    ->group(function () {

        // 📊 Dashboard الرئيسي
        Route::get('/dashboard', [HrController::class, 'index'])->name('dashboard');
        // ═══════════════════════════════════════════════════════════
        // 🔹 مسارات تتبع العمل عن بُعد للمدراء
        // ═══════════════════════════════════════════════════════════

        Route::prefix('remote-work')
            ->name('remote-work.')
            ->middleware(['check.permission:manage_remote_work'])
            ->group(function() {
                
                // بدء/إنهاء الجلسة (للمسؤول الحالي)
                Route::post('/start', [\App\Http\Controllers\Admin\HR\Attendance\RemoteWorkController::class, 'startRemoteWork'])
                    ->name('start');
                Route::post('/end', [\App\Http\Controllers\Admin\HR\Attendance\RemoteWorkController::class, 'endRemoteWork'])
                    ->name('end');
                
                // عرض الجلسات (للمسؤول نفسه أو للـ HR)
                Route::get('/sessions/{adminUuid}', [\App\Http\Controllers\Admin\HR\Attendance\RemoteWorkController::class, 'getSessions'])
                    ->name('sessions');
                
                // تقرير إجمالي (لـ HR/SuperAdmin فقط)
                Route::get('/report', [\App\Http\Controllers\Admin\HR\Attendance\RemoteWorkController::class, 'getRemoteWorkReport'])
                    ->name('report')
                    ->middleware('permission:view_attendance_reports');
            });
        // ═══════════════════════════════════════════════════
        // 👥 إدارة الموظفين (Staff)
        // ═══════════════════════════════════════════════════
        Route::prefix('staff')
            ->middleware(['check.permission:view_staff'])
            ->name('staff.')
            ->group(function () {
                
                Route::resource('/', StaffController::class)
                    ->middleware([
                        'index' => 'check.permission:view_staff',
                        'create' => 'check.permission:create_staff',
                        'store' => 'check.permission:create_staff',
                        'show' => 'check.permission:view_staff',
                        'edit' => 'check.permission:edit_staff',
                        'update' => 'check.permission:edit_staff',
                        'destroy' => 'check.permission:delete_staff',
                    ])
                    ->parameters(['' => 'staff'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);

                Route::post('/import', [StaffController::class, 'import'])->name('import')
                    ->middleware('check.permission:create_staff');
                Route::get('/export', [StaffController::class, 'export'])->name('export')
                    ->middleware('check.permission:export_staff');
                Route::get('/template', function () {
                    return Excel::download(new StaffTemplateExport, 'staff_import_template.xlsx');
                })->name('template');
            });
 

        // ═══════════════════════════════════════════════════
        // 🔐 سياسات الحضور (Attendance Policies)
        // ═══════════════════════════════════════════════════
        Route::prefix('attendance-policies')
            ->middleware(['check.permission:view_attendance_policies'])
            ->name('attendance-policies.')
            ->group(function () {
                Route::resource('/', AttendancePoliciesController::class)
                    ->middleware([
                        'index' => 'check.permission:view_attendance_policies',
                        'create' => 'check.permission:create_attendance_policies',
                        'store' => 'check.permission:create_attendance_policies',
                        'show' => 'check.permission:view_attendance_policies',
                        'edit' => 'check.permission:edit_attendance_policies',
                        'update' => 'check.permission:edit_attendance_policies',
                        'destroy' => 'check.permission:delete_attendance_policies',
                    ])
                    ->parameters(['' => 'attendancePolicy'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // 🔗 تعيين السياسات (Policy Assignments)
        // ═══════════════════════════════════════════════════
        Route::prefix('policy-assignments')
            ->middleware(['check.permission:view_policy_assignments'])
            ->name('policy-assignments.')
            ->group(function () {
                Route::resource('/', PolicyAssignmentController::class)
                    ->middleware([
                        'index' => 'check.permission:view_policy_assignments',
                        'create' => 'check.permission:assign_attendance_policies',
                        'store' => 'check.permission:assign_attendance_policies',
                        'show' => 'check.permission:view_policy_assignments',
                        'edit' => 'check.permission:assign_attendance_policies',
                        'update' => 'check.permission:assign_attendance_policies',
                        'destroy' => 'check.permission:assign_attendance_policies',
                    ])
                    ->parameters(['' => 'policyAssignment'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // 📅 أنواع الإجازات (Leave Types)
        // ═══════════════════════════════════════════════════
        Route::prefix('leave-type')
            ->middleware(['check.permission:view_leave_type'])
            ->name('leave-type.')
            ->group(function () {
                Route::resource('/', LeaveTypeController::class)
                    ->middleware([
                        'index' => 'check.permission:view_leave_type',
                        'create' => 'check.permission:create_leave_type',
                        'store' => 'check.permission:store_leave_type',
                        'show' => 'check.permission:view_leave_type',
                        'edit' => 'check.permission:edit_leave_type',
                        'update' => 'check.permission:edit_leave_type',
                        'destroy' => 'check.permission:destroy_leave_type',
                    ])
                    ->parameters(['' => 'leaveType'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // ⚖️ أرصدة الإجازات (Leave Balances)
        // ═══════════════════════════════════════════════════
        Route::prefix('leave-balance')
            ->middleware(['check.permission:view_leave_balance'])
            ->name('leave-balance.')
            ->group(function () { 
                Route::get('/', [LeaveBalanceController::class, 'index'])->name('index');
                Route::get('/create', [LeaveBalanceController::class, 'create'])->name('create');
                Route::post('/', [LeaveBalanceController::class, 'store'])->name('store');
                Route::get('/{leaveBalance}', [LeaveBalanceController::class, 'show'])->name('show');
                Route::get('/{leaveBalance}/edit', [LeaveBalanceController::class, 'edit'])->name('edit');
                Route::put('/{leaveBalance}', [LeaveBalanceController::class, 'update'])->name('update');
                Route::delete('/{leaveBalance}', [LeaveBalanceController::class, 'destroy'])->name('destroy');
                
                Route::post('/{leaveBalance}/adjust', [LeaveBalanceController::class, 'adjust'])
                    ->name('adjust')
                    ->middleware('check.permission:edit_leave_balance');
            });

        // ═══════════════════════════════════════════════════
        // 📋 طلبات الإجازات (Leave Requests)
        // ═══════════════════════════════════════════════════  

         Route::prefix('HRdashboard/leave-request')
            ->name('leave-request.')
            ->middleware(['auth:admin'])  // ✅ المصادقة فقط، والتحقق من الصلاحيات داخل الـ Controller
            ->group(function() {

                // ═══════════════════════════════════════════════════
                // 🔹 المسارات العامة
                // ═══════════════════════════════════════════════════
                
                Route::get('/', [LeaveRequestController::class, 'index'])->name('index');
                Route::get('/ajax/details', [LeaveRequestController::class, 'getDetails'])->name('get-details');
                Route::get('/{leaveRequest}/print', [LeaveRequestController::class, 'print'])->name('print');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات تقديم الطلب (للموظفين)
                // ═══════════════════════════════════════════════════
                
                Route::get('/create', [LeaveRequestController::class, 'create'])->name('create');
                Route::post('/', [LeaveRequestController::class, 'store'])->name('store');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات التعديل والحذف
                // ═══════════════════════════════════════════════════
                
                Route::get('/{leaveRequest}/edit', [LeaveRequestController::class, 'edit'])->name('edit');
                Route::put('/{leaveRequest}', [LeaveRequestController::class, 'update'])->name('update');
                Route::delete('/{leaveRequest}', [LeaveRequestController::class, 'destroy'])->name('destroy');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات مراجعة مدير القسم
                // ═══════════════════════════════════════════════════
                
                Route::post('/{leaveRequest}/review-department', [LeaveRequestController::class, 'reviewByDepartment'])->name('review-department');
                Route::get('/ajax/department-requests', [LeaveRequestController::class, 'getDepartmentRequests'])->name('get-department-requests');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات الموافقة النهائية من الموارد البشرية
                // ═══════════════════════════════════════════════════
                
                Route::post('/{leave_request}/approve', [LeaveRequestController::class, 'approve'])->name('approve');
                Route::put('/{leave_request}/approve-with-deduction', [LeaveRequestController::class, 'approveWithDeduction'])->name('approve-with-deduction');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات الرفض
                // ═══════════════════════════════════════════════════
                
                Route::post('/{leave_request}/reject', [LeaveRequestController::class, 'reject'])->name('reject');

                // ═══════════════════════════════════════════════════
                // 🔹 مسارات مساعدة (AJAX)
                // ═══════════════════════════════════════════════════
                
                Route::get('/ajax/leave-types', [LeaveRequestController::class, 'getLeaveTypesForStaff'])->name('get-leave-types');
                Route::get('/ajax/stats', [LeaveRequestController::class, 'getStats'])->name('get-stats');
        });

        // ═══════════════════════════════════════════════════
        // 🎫 استقبال الحضور (Reception Attendance)
        // ═══════════════════════════════════════════════════
        Route::prefix('reception')
            ->middleware(['check.permission:access_reception_attendance'])
            ->name('reception.')
            ->group(function () {
                Route::get('/scan', [AttendanceController::class, 'scan'])->name('scan');
                Route::post('/verify', [AttendanceController::class, 'verify'])->name('verify');
                Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
                Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');
            });

        // ═══════════════════════════════════════════════════
        // 👥 فرق الأقسام (Departments Teams)
        // ═══════════════════════════════════════════════════
        Route::prefix('departments-teams')
            ->middleware(['check.permission:view_departments_teams'])
            ->name('departments-teams.')
            ->group(function () {
                Route::get('/trashed', [DepartmentsTeamsController::class, 'trashed'])
                    ->name('trashed');
                Route::post('/{department}/restore', [DepartmentsTeamsController::class, 'restore'])
                    ->name('restore')
                    ->middleware('check.permission:restore_department_team');

                Route::resource('/', DepartmentsTeamsController::class)
                    ->middleware([
                        'index' => 'check.permission:view_departments_teams',
                        'create' => 'check.permission:create_department_team',
                        'store' => 'check.permission:create_department_team',
                        'show' => 'check.permission:view_departments_teams',
                        'edit' => 'check.permission:edit_department_team',
                        'update' => 'check.permission:edit_department_team',
                        'destroy' => 'check.permission:delete_department_team',
                    ])
                    ->parameters(['' => 'department'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // 🔐 إدارة مسؤولي الموارد البشرية (HR Admins)
        // ═══════════════════════════════════════════════════
        Route::prefix('Admins')
            ->middleware(['check.permission:view_hr_admins'])
            ->name('Admins.')
            ->group(function () {
                Route::resource('/', AdminsController::class)
                    ->parameters(['' => 'Admin'])
                    ->middleware([
                        'index' => 'check.permission:view_hr_admins',
                        'create' => 'check.permission:create_hr_admin',
                        'store' => 'check.permission:create_hr_admin',
                        'show' => 'check.permission:view_hr_admins',
                        'edit' => 'check.permission:edit_hr_admin',
                        'update' => 'check.permission:edit_hr_admin',
                        'destroy' => 'check.permission:delete_hr_admin',
                    ])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // ⚙️ إدارة الصلاحيات (Permissions)
        // ═══════════════════════════════════════════════════
        Route::prefix('permissions')
            ->middleware(['check.permission:view_permissions'])
            ->name('permissions.')
            ->group(function () {
                Route::get('/', [PermissionController::class, 'index'])->name('index');
                Route::get('/create', [PermissionController::class, 'create'])->name('create')
                    ->middleware('check.permission:create_permission');
                Route::post('/', [PermissionController::class, 'store'])->name('store')
                    ->middleware('check.permission:create_permission');
                Route::get('/{permission}/edit', [PermissionController::class, 'edit'])->name('edit')
                    ->middleware('check.permission:edit_permission');
                Route::put('/{permission}', [PermissionController::class, 'update'])->name('update')
                    ->middleware('check.permission:edit_permission');
                Route::delete('/{permission}', [PermissionController::class, 'destroy'])->name('destroy')
                    ->middleware('check.permission:delete_permission');
                Route::get('/{permission}', [PermissionController::class, 'show'])->name('show');
            });

        // ═══════════════════════════════════════════════════
        // 🎭 إدارة الأدوار (Roles)
        // ═══════════════════════════════════════════════════
        Route::prefix('roles')
            ->middleware(['check.permission:view_roles'])
            ->name('roles.')
            ->group(function () {
                Route::get('/', [RolesController::class, 'rolesIndex'])->name('index');
                Route::post('/', [RolesController::class, 'storeRole'])->name('store')
                    ->middleware('check.permission:create_role');
                Route::put('/{role}', [RolesController::class, 'updateRole'])->name('update')
                    ->middleware('check.permission:edit_role');
                Route::delete('/{role}', [RolesController::class, 'destroyRole'])->name('destroy')
                    ->middleware('check.permission:delete_role');
            });

        // ═══════════════════════════════════════════════════
        // 📅 إدارة العطلات الرسمية (Holidays)
        // ═══════════════════════════════════════════════════
        Route::prefix('holidays')
            ->middleware(['check.permission:view_holidays'])
            ->name('holidays.')
            ->group(function () {
                Route::resource('/', HolidayController::class)
                    ->middleware([
                        'index' => 'check.permission:view_holidays',
                        'create' => 'check.permission:create_holiday',
                        'store' => 'check.permission:create_holiday',
                        'show' => 'check.permission:view_holidays',
                        'edit' => 'check.permission:edit_holiday',
                        'update' => 'check.permission:edit_holiday',
                        'destroy' => 'check.permission:delete_holiday',
                    ])
                    ->parameters(['' => 'holiday'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // ⏱️ إدارة العمل الإضافي (Overtime)
        // ═══════════════════════════════════════════════════
        Route::prefix('overtime')
            ->middleware(['check.permission:view_overtime'])
            ->name('overtime.')
            ->group(function () {
                Route::resource('/', OvertimeController::class)
                    ->middleware([
                        'index' => 'check.permission:view_overtime',
                        'create' => 'check.permission:create_overtime',
                        'store' => 'check.permission:create_overtime',
                        'show' => 'check.permission:view_overtime',
                        'edit' => 'check.permission:edit_overtime',
                        'update' => 'check.permission:approve_overtime',
                        'destroy' => 'check.permission:delete_overtime',
                    ])
                    ->parameters(['' => 'overtime'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
                    
                Route::post('/{overtime}/approve', [OvertimeController::class, 'approve'])
                    ->name('approve')
                    ->middleware('check.permission:approve_overtime');
            });

        // ═══════════════════════════════════════════════════
        // 🎫 أذونات الحضور (Attendance Permissions)
        // ═══════════════════════════════════════════════════
        Route::prefix('attendance-permissions')
            ->middleware(['check.permission:view_attendance_permissions'])
            ->name('attendance-permissions.')
            ->group(function () {
                Route::resource('/', AttendancePermissionController::class)
                    ->middleware([
                        'index' => 'check.permission:view_attendance_permissions',
                        'create' => 'check.permission:create_attendance_permissions',
                        'store' => 'check.permission:create_attendance_permissions',
                        'show' => 'check.permission:view_attendance_permissions',
                        'edit' => 'check.permission:edit_attendance_permissions',
                        'update' => 'check.permission:approve_attendance_permissions',
                        'destroy' => 'check.permission:delete_attendance_permissions',
                    ])
                    ->parameters(['' => 'attendancePermission'])
                    ->names([
                        'index' => 'index', 'create' => 'create', 'store' => 'store',
                        'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                    ]);
            });

        // ═══════════════════════════════════════════════════
        // 📋 سجلات الحضور للتدقيق (Attendance Logs)
        // ═══════════════════════════════════════════════════
        Route::get('/attendance-logs', [AttendanceLogController::class, 'index'])
            ->name('attendance-logs.index')
            ->middleware('check.permission:view_attendance_logs');

        Route::get('/attendance-logs/show/{id}', [AttendanceLogController::class, 'show'])
            ->name('attendance-logs.show')
            ->middleware('check.permission:show_attendance_logs');

        Route::get('/day/{date}', [AttendanceLogController::class, 'showDay'])
            ->name('attendance-logs.day');

        // ═══════════════════════════════════════════════════
        // 🔲 إدارة رموز QR للموظفين
        // ═══════════════════════════════════════════════════
        Route::prefix('staff-qr')
            ->middleware(['check.permission:manage_staff_qr'])
            ->name('staff-qr.')
            ->group(function () {
                Route::get('/', [StaffQrController::class, 'index'])->name('index');
                Route::post('/generate/{staff}', [StaffQrController::class, 'generate'])->name('generate');
                Route::post('/revoke/{token}', [StaffQrController::class, 'revoke'])->name('revoke');
            });

                // 🔹 المكافآت (Salary Bonuses)
                // داخل مجموعة payroll في routes/web.php

                // ==================== مجموعة Bonuses ====================
            // 🔹 المكافآت (Salary Bonuses)
        // في ملف الرووت الخاص بـ Payroll

        Route::prefix('bonuses')
            ->middleware(['check.permission:view_salary_bonuses'])
            ->name('payroll.bonuses.')
            ->group(function () {
                
                // ✅ العرض - يظهر حسب صلاحية المستخدم
                Route::get('/', [SalaryBonusController::class, 'index'])->name('index');
                
                // ✅ الإنشاء - لمديري الأقسام فقط (للموظفين التابعين لهم)
                Route::get('/create', [SalaryBonusController::class, 'create'])
                    ->middleware(['check.permission:create_salary_bonuses'])
                    ->name('create');
                Route::post('/', [SalaryBonusController::class, 'store'])
                    ->middleware(['check.permission:create_salary_bonuses'])
                    ->name('store');
                
                // ✅ العرض التفصيلي
                Route::get('/{id}', [SalaryBonusController::class, 'show'])->name('show');
                
                // ✅ التعديل - فقط للمكافآت المعلقة ومنشئ الطلب أو مدير القسم
                Route::get('/{id}/edit', [SalaryBonusController::class, 'edit'])
                    ->middleware(['check.permission:edit_salary_bonuses'])
                    ->name('edit');
                Route::put('/{id}', [SalaryBonusController::class, 'update'])
                    ->middleware(['check.permission:edit_salary_bonuses'])
                    ->name('update');
                
                // ✅ الحذف - فقط للمكافآت المعلقة ومنشئ الطلب
                Route::delete('/{id}', [SalaryBonusController::class, 'destroy'])
                    ->middleware(['check.permission:delete_salary_bonuses'])
                    ->name('destroy');
                    
                // ✅ ✅ ✅ الموافقة على المكافآت - للمسؤولين فقط ✅ ✅ ✅
                Route::post('/{id}/approve', [SalaryBonusController::class, 'approve'])
                    ->name('approve')
                    ->middleware(['check.permission:approve_salary_bonuses']);
        });

        // ═══════════════════════════════════════════════════
        // 💰 نظام الرواتب (Payroll) - [مضاف جديد - الأهم]
        // ═══════════════════════════════════════════════════
        Route::prefix('payroll')
            ->middleware(['check.permission:access_payroll'])
            ->name('payroll.')
            ->group(function () {

                // 🔹 هياكل الرواتب (Salary Structures)
                Route::prefix('structures')
                    ->middleware(['check.permission:view_salary_structures'])
                    ->name('structures.')
                    ->group(function () {
                        Route::resource('/', SalaryStructureController::class)
                            ->parameters(['' => 'structure'])
                            ->names([
                                'index' => 'index', 'create' => 'create', 'store' => 'store',
                                'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                            ]);
                    });

                // ✅ معاينة الراتب قبل التوليد - ✅ تم التصحيح هنا
                // ❌ القديم: /payroll/preview/{staffId} → يسبب تكرار /payroll/
                // ✅ الجديد: /preview/{staffId} → المسار الصحيح: /HRdashboard/payroll/preview/{staffId}
                Route::get('/preview/{staffId}', function (Request $request, string $staffId) {
                    $startDate = $request->get('start', date('Y-m-01'));
                    $endDate = $request->get('end', date('Y-m-t'));
                    
                    $structure = \App\Models\SalaryStructure::where('staff_id', $staffId)
                        ->where('is_active', true)
                        ->first();
                    
                    if (!$structure) {
                        return response()->json(['error' => __('HR.NoSalaryStructureFound')], 404);
                    }
                    
                    $result = $structure->calculateSalaryFromAttendance($startDate, $endDate);
                    
                    return response()->json($result);
                })->name('api.preview');

                // 🔹 دورات الرواتب (Payroll Cycles)
                Route::prefix('cycles')
                    ->middleware(['check.permission:view_payroll_cycles'])
                    ->name('cycles.')
                    ->group(function () {
                        Route::resource('/', PayrollCycleController::class)
                            ->parameters(['' => 'cycle'])
                            ->names([
                                'index' => 'index', 'create' => 'create', 'store' => 'store',
                                'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                            ]);
                        
                        Route::post('/{cycle}/generate-payslips', [PayslipController::class, 'generateForCycle'])
                            ->name('generate-payslips')
                            ->middleware('check.permission:generate_payslips');
                    });

                // 🔹 قسائم الرواتب (Payslips)
                Route::prefix('payslips')
                    ->middleware(['check.permission:view_payslips'])
                    ->name('payslips.')
                    ->group(function () {
                        Route::resource('/', PayslipController::class)
                            ->only(['index', 'show', 'edit', 'update'])
                            ->parameters(['' => 'payslip'])
                            ->names([
                                'index' => 'index', 'show' => 'show', 'edit' => 'edit', 'update' => 'update',
                            ]);
                        
                        Route::post('payroll/cycles/{cycle}/approve', [PayslipController::class, 'approveCycle'])
                        ->name('cycles.approve');
                        
                        Route::get('/{payslip}/print', [PayslipController::class, 'print'])
                            ->name('print');
                    });

                // 🔹 الخصومات (Salary Deductions)
                Route::prefix('deductions')
                    ->middleware(['check.permission:view_salary_deductions'])
                    ->name('deductions.')
                    ->group(function () {
                        Route::resource('/', SalaryDeductionController::class)
                            ->parameters(['' => 'deduction'])
                            ->names([
                                'index' => 'index', 'create' => 'create', 'store' => 'store',
                                'show' => 'show', 'edit' => 'edit', 'update' => 'update', 'destroy' => 'destroy',
                            ]);
                    });

            // ==================== روت الموافقة على الوقت الإضافي (خارج مجموعة Bonuses) ====================
            // ✅ هذا الروت خاص بـ Overtime وليس Bonus، لذا يجب أن يكون منفصلاً
            // ✅ استخدام POST فقط (أبسط وأضمن)
            Route::post('overtime/{overtime}/approve', [OvertimeController::class, 'approve'])
                ->middleware(['check.permission:approve_overtime'])
                ->name('overtime.approve');

                // 🔹 سجلات الدفع (Salary Payments)
                Route::prefix('payments')
                    ->middleware(['check.permission:view_salary_payments'])
                    ->name('payments.')
                    ->group(function () {
                        Route::resource('/', SalaryPaymentController::class)
                            ->only(['index', 'store', 'show'])
                            ->parameters(['' => 'payment'])
                            ->names([
                                'index' => 'index', 'store' => 'store', 'show' => 'show',
                            ]);
                    });
            });

        // ═══════════════════════════════════════════════════
        // 📊 تقارير الموارد البشرية (HR Reports)
        // ═══════════════════════════════════════════════════
        Route::prefix('reports')
            ->middleware(['check.permission:view_hr_reports'])
            ->name('reports.')
            ->group(function () {
                Route::get('/', [HrReportsController::class, 'index'])->name('index');
                Route::get('/attendance', [HrReportsController::class, 'attendance'])->name('attendance');
                Route::get('/leaves', [HrReportsController::class, 'leaves'])->name('leaves');
                Route::get('/payroll', [HrReportsController::class, 'payroll'])->name('payroll');
                Route::get('/departments', [HrReportsController::class, 'departments'])->name('departments');
                Route::get('/export/{type}', [HrReportsController::class, 'export'])->name('export');
            });
    });

        // 🔥 Sales Manager Dashboard
        Route::prefix('salesmanagerdashboard')
            ->middleware(['check.permission:access_sales_manager_dashboard'])
            ->name('sales.manager.')
            ->group(function () {
                Route::get('confirmed-leads', [ConfirmedLeadsController::class, 'index'])->name('confirmed-leads.index');
                Route::post('confirmed-leads/{lead}/convert', [ConfirmedLeadsController::class, 'convertToStudent'])
                    ->name('confirmed-leads.convert');
                Route::post('confirmed-leads/bulk-convert', [ConfirmedLeadsController::class, 'bulkConvertToStudent'])
                    ->name('confirmed-leads.bulk-convert');

                // 1. المسارات الأساسية
                Route::get('/dashboard', [SalesManagerController::class, 'index'])->name('dashboard');
                Route::get('/leads', [SalesManagerController::class, 'leads'])->name('leads');
                Route::get('/assigned-leads', [SalesManagerController::class, 'assignedLeads'])->name('assigned-leads');
                Route::get('/unassigned-leads', [SalesManagerController::class, 'unassignedLeads'])->name('unassigned-leads');

                // 2. Lead Sources
                Route::get('lead-sources/trashed', [LeadSourcesController::class, 'trashed'])->name('lead-sources.trashed')
                    ->middleware('check.permission:view_lead_sources');
                Route::post('lead-sources/trashed/{leadSource}/restore', [LeadSourcesController::class, 'restore'])->name('lead-sources.restore')
                    ->middleware('check.permission:restore_lead_source');
                Route::delete('lead-sources/trashed/{leadSource}/force-delete', [LeadSourcesController::class, 'forceDelete'])->name('lead-sources.force-delete')
                    ->middleware('check.permission:delete_lead_source');
                Route::get('lead-sources', [LeadSourcesController::class, 'index'])->name('lead-sources.index')
                    ->middleware('check.permission:view_lead_sources');
                Route::get('lead-sources/create', [LeadSourcesController::class, 'create'])->name('lead-sources.create')
                    ->middleware('check.permission:create_lead_source');
                Route::post('lead-sources', [LeadSourcesController::class, 'store'])->name('lead-sources.store')
                    ->middleware('check.permission:create_lead_source');
                Route::get('lead-sources/{lead_source}/edit', [LeadSourcesController::class, 'edit'])->name('lead-sources.edit')
                    ->middleware('check.permission:edit_lead_source');
                Route::put('lead-sources/{lead_source}', [LeadSourcesController::class, 'update'])->name('lead-sources.update')
                    ->middleware('check.permission:edit_lead_source');
                Route::delete('lead-sources/{lead_source}', [LeadSourcesController::class, 'destroy'])->name('lead-sources.destroy')
                    ->middleware('check.permission:delete_lead_source');
                Route::post('lead-sources/{leadSource}/refresh-stats', [LeadSourcesController::class, 'refreshStats'])->name('lead-sources.refresh-stats')
                    ->middleware('check.permission:manage_lead_sources');

                // 3. Leads Management
                Route::resource('leads', LeadController::class)
                    ->middleware([
                        'index' => 'check.permission:view_leads',
                        'create' => 'check.permission:create_lead',
                        'store' => 'check.permission:create_lead',
                        'show' => 'check.permission:view_leads',
                        'edit' => 'check.permission:edit_lead',
                        'update' => 'check.permission:edit_lead',
                        'destroy' => 'check.permission:delete_lead',
                    ]);

                Route::resource('AssignedLeads', AssignedLeadsController::class)
                    ->middleware(['index' => 'check.permission:view_AssignedLeads']);

                Route::resource('unassignedleads', UnassignedLeadsController::class)
                    ->middleware(['index' => 'check.permission:view_unassignedleads']);

                // 4. Team Management
                Route::get('/Team/agent/{agentUuid}', [TeamController::class, 'agentProfile'])->name('team.agent-profile')
                    ->middleware('check.permission:view_salseagent');
                Route::get('/Team/agent/{agentUuid}/leads', [TeamController::class, 'agentLeads'])->name('team.agent-leads')
                    ->middleware('check.permission:view_salseagent');
                Route::get('/Team/agent/{agentUuid}/calls', [TeamController::class, 'agentCalls'])->name('team.agent-calls')
                    ->middleware('check.permission:view_salseagent');

                Route::resource('Team', TeamController::class)
                    ->middleware(['index' => 'check.permission:view_salseagent']);

                // 5. Leads Details & Management
                Route::get('/leads/{lead}/details', [LeadController::class, 'showDetails'])->name('leads.details')
                    ->middleware('check.permission:view_leads');
                Route::get('/leads/trashed', [LeadController::class, 'trashed'])->name('leads.trashed')
                    ->middleware('check.permission:view_leads');
                Route::post('/leads/trashed/{lead}/restore', [LeadController::class, 'restore'])->name('leads.restore')
                    ->middleware('check.permission:restore_lead');
                Route::delete('/leads/trashed/{lead}/force-delete', [LeadController::class, 'forceDelete'])->name('leads.force-delete')
                    ->middleware('check.permission:delete_lead');
                Route::post('/leads/{lead}/assign', [LeadController::class, 'assign'])->name('leads.assign')
                    ->middleware('check.permission:assign_leads');
                Route::post('/leads/{lead}/update-status', [LeadController::class, 'updateStatus'])->name('leads.update-status')
                    ->middleware('check.permission:update_lead_status');

                // 7. Call Scripts Management
                Route::resource('call-scripts', CallScriptController::class)
                    ->except(['show'])
                    ->names([
                        'index' => 'call-scripts.index',
                        'create' => 'call-scripts.create',
                        'store' => 'call-scripts.store',
                        'edit' => 'call-scripts.edit',
                        'update' => 'call-scripts.update',
                        'destroy' => 'call-scripts.destroy',
                    ])
                    ->middleware([
                        'index' => 'check.permission:manage_call_scripts',
                        'create' => 'check.permission:manage_call_scripts',
                        'store' => 'check.permission:manage_call_scripts',
                        'edit' => 'check.permission:manage_call_scripts',
                        'update' => 'check.permission:manage_call_scripts',
                        'destroy' => 'check.permission:manage_call_scripts',
                    ]);

                Route::get('/call-scripts/{script}/usage-report/export-pdf', [CallScriptController::class, 'exportUsageReportPDF'])
                    ->name('call-scripts.usage-report.export-pdf');
                Route::post('/scripts/toggle-status', [CallScriptController::class, 'toggleStatus'])
                    ->name('scripts.toggle-status')
                    ->middleware(['auth', 'permission:manage-scripts']);
                Route::get('call-scripts/{script}/usage', [CallScriptController::class, 'usageReport'])
                    ->name('call-scripts.usage')
                    ->middleware('check.permission:view_call_scripts');
                Route::get('call-scripts/usage-report-global', [CallScriptController::class, 'usageReportGlobal'])
                    ->name('call-scripts.usage-report-global')
                    ->middleware('check.permission:view_call_scripts');
                Route::post('call-scripts/import-from-template', [CallScriptController::class, 'importFromTemplate'])
                    ->name('call-scripts.import-from-template')
                    ->middleware('check.permission:manage_call_scripts');
                Route::get('api/call-scripts/{scriptId}', [CallScriptController::class, 'getScriptDetails'])
                    ->name('api.call-scripts.show')
                    ->middleware('check.permission:view_call_scripts');

                // 8. Call Reviews
                Route::prefix('Call-Review')
                    ->name('call-reviews.')
                    ->middleware(['check.permission:manage_Call_Reviews'])
                    ->group(function () {
                        Route::get('/', [CallReviewController::class, 'index'])->name('index');
                        Route::get('/show', [CallReviewController::class, 'show'])->name('show');
                        Route::get('/{callRecord}', [CallReviewController::class, 'review'])->name('review');
                        Route::post('/call-reviews/{callRecord}', [CallReviewController::class, 'store'])->name('store');
                        Route::get('/call-reviews/reports', [CallReviewController::class, 'reports'])->name('reports');
                        Route::post('/{review}/mark-as-resolved', [CallReviewController::class, 'markAsResolved'])->name('mark-as-resolved');
                    });

                // 9. الإشعارات
                Route::post('/{notification}/read', function ($notification) {
                    $notification = auth('admin')->user()->notifications()->findOrFail($notification);
                    $notification->markAsRead();
                    return response()->json(['success' => true]);
                })->name('notifications.read');

                Route::post('/mark-all-read', function () {
                    auth('admin')->user()->unreadNotifications->markAsRead();
                    return redirect()->back()->with('success', 'تم وضع كل الإشعارات كمقروءة');
                })->name('notifications.mark-all-read');

                Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])
                    ->name('notifications.index');

                Route::get('/call-records/{callRecord}', [CallRecordController::class, 'show'])->name('call-records.show');

                // 10. Sales Agent Performance
                Route::prefix('SalesAgentPerformance')
                    ->name('performance.')
                    ->middleware(['check.permission:manage_sales_agent_performance'])
                    ->group(function () {
                        Route::get('/', [SalesAgentPerformanceController::class, 'dashboard'])->name('dashboard');
                        Route::get('/ajax', [SalesAgentPerformanceController::class, 'performanceAjax'])->name('ajax');
                        Route::get('/export/pdf', [SalesAgentPerformanceController::class, 'exportPdf'])->name('export.pdf');
                        Route::get('/weeklyperformance', [SalesAgentPerformanceController::class, 'weeklyDashboard'])->name('weeklyDashboard');
                        Route::get('/weekly-performance/ajax', [SalesAgentPerformanceController::class, 'weeklyPerformanceAjax'])->name('weekly.ajax');
                        Route::get('/weekly-performance/export/pdf', [SalesAgentPerformanceController::class, 'exportWeeklyPdf'])->name('export.weekly.pdf');
                    });

                // 11. إشعارات إضافية
                Route::post('/admin/notifications/{id}/mark-as-read', function (Request $request, string $id) {
                    $user = auth('admin')->user();
                    $notification = $user->notifications()->where('id', $id)->first();
                    if ($notification) {
                        $notification->markAsRead();
                    }
                    return response()->json(['success' => true]);
                })->name('notifications.mark.as.read');
            });

        // Sales Agent Dashboard Routes
        Route::prefix('salesagentdashboard')
            ->middleware(['auth:admin', 'check.permission:access_sales_agent_dashboard'])
            ->name('sales.agent.')
            ->group(function () {
                Route::get('/dashboard', [SalesAgentController::class, 'dashboard'])->name('dashboard');
                Route::get('/CallHistory', [SalesAgentController::class, 'CallHistory'])->name('call-history.index')
                    ->middleware('check.permission:view_call_history');
                Route::get('/ScreeningForms', [SalesAgentController::class, 'ScreeningForms'])->name('screening-forms.index')
                    ->middleware('check.permission:access_screening_forms');
                Route::get('/TrainingResources', [SalesAgentController::class, 'TrainingResources'])->name('training-resources.index')
                    ->middleware('check.permission:access_training_resources');
                Route::get('/PerformanceDashboard', [SalesAgentController::class, 'PerformanceDashboard'])->name('performance-dashboard.index')
                    ->middleware('check.permission:view_performance_dashboard');
                Route::get('/assigned-leads', [SalesAgentController::class, 'assignedLeads'])->name('assigned-leads.index')
                    ->middleware('check.permission:view_assigned_leads');
                Route::get('/leads-show', [SalesAgentController::class, 'leadsshow'])->name('leads.show')
                    ->middleware('check.permission:view_assigned_leads');

                Route::resource('SalesAgentlead', MyLeadsController::class)
                    ->parameters(['SalesAgentlead' => 'lead'])
                    ->names([
                        'index' => 'my-leads.index',
                        'create' => 'my-leads.create',
                        'store' => 'my-leads.store',
                        'show' => 'my-leads.show',
                        'edit' => 'my-leads.edit',
                        'update' => 'my-leads.update',
                        'destroy' => 'my-leads.destroy',
                    ])
                    ->middleware([
                        'index' => 'check.permission:view_my_leads',
                        'create' => 'check.permission:create_lead',
                        'store' => 'check.permission:create_lead',
                        'show' => 'check.permission:view_my_leads',
                        'edit' => 'check.permission:edit_lead',
                        'update' => 'check.permission:edit_lead',
                        'destroy' => 'check.permission:delete_lead',
                    ]);

                Route::get('/courses/instances/{instance}', [App\Http\Controllers\Admin\CustomerServices\Courses\CourseInstanceController::class, 'show'])
                    ->name('courses.instances.show')
                    ->middleware('check.permission:view_course_instances');

                Route::post('/scholarships/submit', [CallRecordController::class, 'submitScholarshipApplication'])
                    ->name('scholarships.submit');

                Route::prefix('call-records')
                    ->name('call-records.')
                    ->middleware(['check.permission:manage_call_records'])
                    ->group(function () {
                        Route::get('/create', [CallRecordController::class, 'create'])->name('create');
                        Route::post('/', [CallRecordController::class, 'store'])->name('store');
                        Route::get('/{callRecord}', [CallRecordController::class, 'show'])->name('show');
                        Route::get('/{callRecord}/edit', [CallRecordController::class, 'edit'])->name('edit');
                        Route::put('/{callRecord}', [CallRecordController::class, 'update'])->name('update');
                        Route::delete('/{callRecord}', [CallRecordController::class, 'destroy'])->name('destroy');
                        Route::get('/NewCall', [CallRecordController::class, 'todayFollowups'])->name('new-call.index')
                            ->middleware('check.permission:make_new_calls');
                        Route::get('/leads/{lead}/start', [CallRecordController::class, 'startCall'])->name('start')
                            ->middleware('check.permission:make_calls');
                        Route::post('/leads/{lead}/end', [CallRecordController::class, 'endCall'])->name('end')
                            ->middleware('check.permission:record_calls');
                        Route::get('/leads/{lead}/history', [CallRecordController::class, 'callHistory'])->name('history');
                        Route::get('/{callRecord}', [CallRecordController::class, 'show'])->name('show');
                        Route::delete('/{callRecord}/recording', [CallRecordController::class, 'destroyRecording'])->name('destroy-recording');
                        Route::get('/{callRecord}/download', [CallRecordController::class, 'downloadRecording'])->name('download');
                        Route::post('/leads/{lead}/request-policy-change', [CallRecordController::class, 'requestPolicyChange'])
                            ->name('request-policy-change')
                            ->middleware('check.permission:record_calls');
                    });

                Route::prefix('activities')
                    ->name('activities.')
                    ->middleware(['check.permission:manage_activities'])
                    ->group(function () {
                        Route::post('/leads/{lead}', [CallActivityController::class, 'store'])->name('store');
                        Route::put('/{activity}', [CallActivityController::class, 'update'])->name('update');
                        Route::delete('/{activity}', [CallActivityController::class, 'destroy'])->name('destroy');
                        Route::patch('/{activity}/complete', [CallActivityController::class, 'markAsCompleted'])->name('complete');
                        Route::patch('/{activity}/cancel', [CallActivityController::class, 'markAsCancelled'])->name('cancel');
                        Route::get('/{activity}', [CallActivityController::class, 'show'])->name('show');
                        Route::get('/leads/{lead}', [CallActivityController::class, 'index'])->name('index');
                    });

                Route::prefix('leads')
                    ->name('leads.')
                    ->group(function () {
                        Route::get('/{lead}', [SalesAgentController::class, 'viewLead'])->name('view')
                            ->middleware('check.permission:view_assigned_leads');
                        Route::patch('/{lead}/status', [SalesAgentController::class, 'updateStatus'])->name('update-status')
                            ->middleware('check.permission:update_lead_status');
                        Route::post('/{lead}/notes', [SalesAgentController::class, 'addNote'])->name('add-note')
                            ->middleware('check.permission:add_lead_notes');
                        Route::post('/{lead}/actions/{action}', [SalesAgentController::class, 'quickAction'])->name('quick-action')
                            ->middleware('check.permission:perform_lead_actions');
                    });

                Route::prefix('reports')
                    ->name('reports.')
                    ->middleware(['check.permission:view_reports'])
                    ->group(function () {
                        Route::get('/calls', [SalesAgentController::class, 'callsReport'])->name('calls');
                        Route::get('/leads', [SalesAgentController::class, 'leadsReport'])->name('leads');
                        Route::get('/performance', [SalesAgentController::class, 'performanceReport'])->name('performance');
                        Route::post('/export', [SalesAgentController::class, 'exportReport'])->name('export');
                    });

                Route::prefix('training')
                    ->name('training.')
                    ->middleware(['check.permission:access_training'])
                    ->group(function () {
                        Route::get('/', [SalesAgentController::class, 'trainingIndex'])->name('index');
                        Route::get('/materials', [SalesAgentController::class, 'trainingMaterials'])->name('materials');
                        Route::get('/recordings', [SalesAgentController::class, 'trainingRecordings'])->name('recordings');
                        Route::post('/complete/{module}', [SalesAgentController::class, 'completeTraining'])->name('complete');
                    });
            });

        // API Routes for Sales Agent Features
        Route::prefix('api')
            ->middleware(['auth:admin'])
            ->name('api.')
            ->group(function () {
                Route::get('/admin/sales-agent/scripts/{script}/blocks', [App\Http\Controllers\Admin\SalesAgent\CallRecord\CallRecordController::class, 'getScriptBlocks'])
                    ->name('scripts.blocks');
                Route::get('/courses/{course}/details', [App\Http\Controllers\Admin\SalesAgent\CallRecord\CallRecordController::class, 'getCourseDetails'])
                    ->name('courses.details');
                Route::get('/courses/instances/{instance}/details', [App\Http\Controllers\Admin\SalesAgent\CallRecord\CallRecordController::class, 'getInstanceDetails'])
                    ->name('courses.instances.details');
            });

        // Accounting Routes
        Route::prefix('accounting')
            ->middleware(['auth', 'check.permission:access_accounting_dashboard'])
            ->name('accounting.')
            ->group(function () {
                Route::get('/dashboard', [AccountingController::class, 'dashboard'])->name('dashboard');

                Route::prefix('students/enrollments')
                    ->middleware('check.permission:view_students_enrollments')
                    ->name('students.enrollments.')
                    ->controller(EnrollmentController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create-from-lead/{lead}', 'createFromLead')->name('create-from-lead');
                        Route::post('/store-from-lead/{lead}', 'storeFromLead')->name('store-from-lead');
                        Route::get('/{enrollment}', 'show')->name('show');
                        Route::put('/{enrollment}/payment', 'updatePaymentStatus')->name('payment.update');
                        Route::patch('/{enrollment}/status', 'updateEnrollmentStatus')->name('status.update');
                        Route::delete('/{enrollment}', 'destroy')->name('destroy');
                        Route::get('/student/{student}', 'studentEnrollments')->name('student-enrollments');
                        Route::get('/revenue-report', 'revenueReport')->name('revenue-report')
                            ->middleware('check.permission:view_revenue_reports');
                    });

                Route::prefix('finance')->name('finance.')->group(function () {
                    Route::prefix('payment-policies')
                        ->middleware('check.permission:manage_payment_policies')
                        ->name('payment-policies.')
                        ->controller(PaymentPolicyController::class)
                        ->group(function () {
                            Route::get('/', 'index')->name('index');
                            Route::get('/create', 'create')->name('create');
                            Route::post('/', 'store')->name('store');
                            Route::get('/{policy}', 'show')->name('show');
                            Route::get('/{policy}/edit', 'edit')->name('edit');
                            Route::put('/{policy}', 'update')->name('update');
                            Route::post('/{policy}/toggle-status', 'toggleStatus')->name('toggle-status');
                            Route::delete('/{policy}', 'destroy')->name('destroy');
                        });

                    Route::prefix('financial-assessments')
                        ->middleware('check.permission:manage_financial_assessments')
                        ->name('financial-assessments.')
                        ->controller(FinancialAssessmentController::class)
                        ->group(function () {
                            Route::get('/', 'index')->name('index');
                            Route::get('/create/{lead}', 'create')->name('create');
                            Route::post('/store/{lead}', 'store')->name('store');
                            Route::get('/{assessment}', 'show')->name('show');
                            Route::get('/{assessment}/review', 'review')->name('review');
                            Route::post('/{assessment}/submit-review', 'submitReview')->name('submit-review');
                            Route::delete('/{assessment}', 'destroy')->name('destroy');
                            Route::prefix('documents')->name('documents.')->group(function () {
                                Route::get('/{document}/download', 'downloadDocument')->name('download');
                                Route::delete('/{document}', 'deleteDocument')->name('delete');
                            });
                        });

                    Route::prefix('financial-plans')
                        ->middleware('check.permission:manage_financial_plans')
                        ->name('financial-plans.')
                        ->controller(EnrollmentFinancialPlanController::class)
                        ->group(function () {
                            Route::get('/', 'index')->name('index');
                            Route::get('/create/{enrollment}', 'create')->name('create');
                            Route::post('/store/{enrollment}', 'store')->name('store');
                            Route::get('/{plan}', 'show')->name('show');
                            Route::post('/{plan}/installments/{installment}/update-status', 'updateInstallmentStatus')->name('installments.update-status');
                            Route::delete('/{plan}', 'destroy')->name('destroy');
                        });
                });

                Route::prefix('accounting/scholarships')
                    ->middleware(['auth', 'check.permission:access_scholarships_dashboard'])
                    ->name('scholarships.')
                    ->group(function () {
                        Route::prefix('programs')
                            ->middleware('check.permission:manage_scholarship_programs')
                            ->name('programs.')
                            ->controller(\App\Http\Controllers\Admin\Accounting\Scholarships\ScholarshipProgramController::class)
                            ->group(function () {
                                Route::get('/', 'index')->name('index');
                                Route::get('/create', 'create')->name('create');
                                Route::post('/', 'store')->name('store');
                                Route::get('/{program}', 'show')->name('show');
                                Route::get('/{program}/edit', 'edit')->name('edit');
                                Route::put('/{program}', 'update')->name('update');
                                Route::post('/{program}/toggle-status', 'toggleStatus')->name('toggle-status');
                                Route::delete('/{program}', 'destroy')->name('destroy');
                                Route::get('/export', 'export')->name('export');
                            });

                        Route::prefix('applications')
                            ->middleware('check.permission:manage_scholarship_applications')
                            ->name('applications.')
                            ->controller(\App\Http\Controllers\Admin\Accounting\Scholarships\ScholarshipApplicationController::class)
                            ->group(function () {
                                Route::get('/', 'index')->name('index');
                                Route::get('/create-from-lead/{lead}', 'createFromLead')->name('create-from-lead');
                                Route::post('/store-from-lead/{lead}', 'storeFromLead')->name('store-from-lead');
                                Route::get('/{application}', 'show')->name('show');
                                Route::get('/{application}/review', 'review')->name('review');
                                Route::post('/{application}/submit-review', 'submitReview')->name('submit-review');
                                Route::put('/{application}', 'update')->name('update');
                                Route::post('/{application}/withdraw', 'withdraw')->name('withdraw');
                                Route::delete('/{application}', 'destroy')->name('destroy');
                                Route::get('/{application}/documents/{document}/download', 'downloadDocument')->name('download-document');
                                Route::get('/report', 'report')->name('report');
                            });
                    });

                Route::prefix('lead-payment-policies')
                    ->middleware('check.permission:accept_lead_payment_policy')
                    ->name('lead-payment-policies.')
                    ->controller(LeadPaymentPolicyController::class)
                    ->group(function () {
                        Route::get('/', [LeadPaymentPolicyController::class, 'index'])->name('index');
                        Route::get('/{id}', [LeadPaymentPolicyController::class, 'show'])->name('show');
                        Route::get('/{id}/review', [LeadPaymentPolicyController::class, 'review'])->name('review');
                        Route::match(['post', 'patch'], '/{id}/review', [LeadPaymentPolicyController::class, 'submitReview'])->name('review.submit');
                        Route::patch('/{id}/notes', [LeadPaymentPolicyController::class, 'updateNotes'])->name('notes.update');
                        Route::post('/{id}/reset', [LeadPaymentPolicyController::class, 'resetToPending'])->name('reset');
                        Route::delete('/{id}', [LeadPaymentPolicyController::class, 'destroy'])->name('destroy');
                        Route::get('/export', [LeadPaymentPolicyController::class, 'export'])->name('export');
                        Route::get('/api/stats', [LeadPaymentPolicyController::class, 'apiStats'])->name('api.stats');
                    });

                Route::prefix('transferred-funds')
                    ->middleware('check.permission:view_transferred_funds')
                    ->name('transferred-funds.')
                    ->controller(TransferredfundsController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/{transfer}', 'show')->name('show');
                        Route::get('/export', 'export')->name('export')->middleware('check.permission:export_transferred_funds');
                        Route::patch('/{transfer}/status', 'updateStatus')->name('status.update')->middleware('check.permission:edit_transferred_funds');
                        Route::post('/{transfer}/confirm-treasury', 'confirmTreasuryEntry')->name('treasury.confirm')->middleware('check.permission:confirm_treasury_entry');
                        Route::post('/refresh-stats', 'refreshStats')->name('stats.refresh')->middleware('check.permission:refresh_accounting_stats');
                    });

                Route::prefix('wallets')
                    ->middleware('check.permission:view_wallets')
                    ->name('wallets.')
                    ->controller(WalletsController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create', 'create')->name('create')->middleware('check.permission:create_wallets');
                        Route::post('/', 'store')->name('store')->middleware('check.permission:create_wallets');
                        Route::get('/{wallet}', 'show')->name('show');
                        Route::get('/{wallet}/edit', 'edit')->name('edit')->middleware('check.permission:edit_wallets');
                        Route::put('/{wallet}', 'update')->name('update')->middleware('check.permission:edit_wallets');
                        Route::post('/{wallet}/toggle-status', 'toggleStatus')->name('toggle-status')->middleware('check.permission:edit_wallets');
                        Route::post('/{wallet}/set-default', 'setAsDefault')->name('set-default')->middleware('check.permission:edit_wallets');
                        Route::delete('/{wallet}', 'destroy')->name('destroy')->middleware('check.permission:delete_wallets');
                        Route::get('/export', 'export')->name('export')->middleware('check.permission:export_wallets');
                        Route::post('/refresh-stats', 'refreshStats')->name('stats.refresh')->middleware('check.permission:refresh_accounting_stats');
                    });

                Route::controller(AccountingController::class)->group(function () {
                    Route::get('/escalations', 'escalations')->name('escalations')->middleware('check.permission:view_escalations');
                    Route::get('/scholarships', 'scholarships')->name('scholarships')->middleware('check.permission:manage_scholarships');
                    Route::get('/refunds', 'refunds')->name('refunds')->middleware('check.permission:process_refunds');
                    Route::get('/payments', 'payments')->name('payments')->middleware('check.permission:view_payments');
                    Route::get('/installments', 'installments')->name('installments')->middleware('check.permission:manage_installments');
                    Route::get('/student-payments', 'studentPayments')->name('student-payments')->middleware('check.permission:view_student_payments');
                    Route::get('/reports', 'reports')->name('reports')->middleware('check.permission:view_financial_reports');
                    Route::get('/revenue', 'revenue')->name('revenue')->middleware('check.permission:view_revenue');
                    Route::get('/audit', 'audit')->name('audit')->middleware('check.permission:access_audit_logs');
                    Route::get('/settings', 'settings')->name('settings')->middleware('check.permission:manage_accounting_settings');
                    Route::get('/payroll', 'payroll')->name('payroll')->middleware('check.permission:manage_payroll');
                    Route::get('/employees', 'employees')->name('employees')->middleware('check.permission:view_accounting_employees');
                    Route::get('/invoice', 'invoice')->name('invoice')->middleware('check.permission:generate_invoices');
                    Route::get('/monthly', 'monthly')->name('monthly')->middleware('check.permission:view_monthly_statements');
                    Route::get('/payrollreports', 'payrollreports')->name('payrollreports')->middleware('check.permission:view_payroll_reports');
                    Route::get('/loans', 'loans')->name('loans')->middleware('check.permission:manage_employee_loans');
                    Route::get('/commissions', 'commissions')->name('commissions')->middleware('check.permission:manage_commissions');
                });
            });

        // ========================================
        // ✅ Customer Services - ✅ تم تصحيح الـ Prefix
        // ========================================
        Route::prefix('customer-services')
            ->middleware(['check.permission:access_customer_services_dashboard'])
            ->name('customer-services.')
            ->group(function () {

                Route::get('/dashboard', [SalesAgentController::class, 'dashboard'])->name('dashboard');

                Route::prefix('admin/customer-services/students')
                    ->middleware('check.permission:view_customer_profile')
                    ->name('students.')
                    ->group(function () {
                        Route::get('/', [leadstostudentsController::class, 'index'])->name('index');
                        Route::get('/{student}', [leadstostudentsController::class, 'show'])->name('show');
                        Route::get('/export', [leadstostudentsController::class, 'export'])->name('export');
                        Route::patch('/{student}/status', [leadstostudentsController::class, 'updateStatus'])->name('status.update');
                        Route::post('/refresh-stats', [leadstostudentsController::class, 'refreshStats'])->name('stats.refresh');
                    });

                
                Route::prefix('admin/customer-services/studentsrate')
                    ->middleware('check.permission:view_customer_profile')
                    ->name('studentsrate.')
                    ->group(function () {
                        Route::get('/', [studentsController::class, 'index'])->name('index');
                        Route::get('/{student}/profile', [studentsController::class, 'show'])->name('profile.show');
                        Route::get('/students', [studentsController::class, 'export'])->name('export');

                    });

                
                Route::prefix('admin/customer-services/coursecompletioncertificate')
                    ->middleware('check.permission:obtaining_a_course_completion_certificate')
                    ->name('coursecompletioncertificate.')
                    ->group(function () {
                        
        // ✅ عرض القائمة الرئيسية
        Route::get('/', [CourseCompletionCertificateController::class, 'index'])
            ->name('index')
            ->can('view_course_instances_assigned_agents');

            // داخل مجموعة مسارات course-completion-certificates
        Route::get('/{id}/download-all', [CourseCompletionCertificateController::class, 'downloadCertificatesForAllStudents'])
            ->name('download-all')
            ->can('generate_course_completion_certificate');
        
        // ✅ عرض نموذج الإنشاء
        Route::get('/create', [CourseCompletionCertificateController::class, 'create'])
            ->name('create')
            ->can('create_course_instances_assigned_agents');
        
        // ✅ حفظ دورة جديدة
        Route::post('/', [CourseCompletionCertificateController::class, 'store'])
            ->name('store')
            ->can('create_course_instances_assigned_agents');
        
        // ✅ عرض تفاصيل دورة
        Route::get('/{id}', [CourseCompletionCertificateController::class, 'show'])
            ->name('show')
            ->can('view_course_instances_assigned_agents');
        
        // ✅ عرض نموذج التعديل
        Route::get('/{id}/edit', [CourseCompletionCertificateController::class, 'edit'])
            ->name('edit')
            ->can('edit_course_instances_assigned_agents');
        
        // ✅ تحديث دورة
        Route::put('/{id}', [CourseCompletionCertificateController::class, 'update'])
            ->name('update')
            ->can('edit_course_instances_assigned_agents');
        
        // ✅ حذف دورة
        Route::delete('/{id}', [CourseCompletionCertificateController::class, 'destroy'])
            ->name('destroy')
            ->can('delete_course_instances_assigned_agents');
        
        // ✅ استعادة دورة محذوفة (Soft Delete)
        Route::post('/{id}/restore', [CourseCompletionCertificateController::class, 'restore'])
            ->name('restore')
            ->can('delete_course_instances_assigned_agents');
        
        // ==================== Export & Import ====================
        
        // ✅ تصدير إلى Excel
        Route::get('/export', [CourseCompletionCertificateController::class, 'export'])
            ->name('export')
            ->can('export_course_instances_assigned_agents');
        
        // ✅ استيراد من Excel
        Route::post('/import', [CourseCompletionCertificateController::class, 'import'])
            ->name('import')
            ->can('import_course_instances_assigned_agents');
        
        // ==================== Certificate Generation ====================
        
        // ✅ معاينة الشهادة قبل التحميل
        Route::get('/{id}/preview', [CourseCompletionCertificateController::class, 'previewCertificate'])
            ->name('preview')
            ->can('generate_course_completion_certificate');
        
        // ✅ تحميل الشهادة (PDF)
        Route::get('/{id}/download', [CourseCompletionCertificateController::class, 'downloadCertificate'])
            ->name('download')
            ->can('generate_course_completion_certificate');

        // تصدير درجات الطلاب لملف إكسيل
        Route::get('/customer-services/course-completion-certificates/{id}/export-grades', 
            [CourseCompletionCertificateController::class, 'exportStudentGrades'])
            ->name('export-grades')
            ->middleware('auth:admin');
        
        // ==================== AJAX / DataTable ====================
        
        // ✅ جلب البيانات لـ DataTable
        Route::get('/data', [CourseCompletionCertificateController::class, 'getData'])
            ->name('data');
        
                    });

                Route::prefix('admin/customer-services/agents')
                    ->middleware('check.permission:view_course_instances_assigned_agents')
                    ->name('AssignedAgents.')
                    ->group(function () {
                        Route::get('/', [AssignedCustoomerservicesAgentController::class, 'index'])->name('index');
                        Route::get('/{courseInstance}', [AssignedCustoomerservicesAgentController::class, 'show'])->name('show');
                        Route::get('/{courseInstance}/assign', [AssignedCustoomerservicesAgentController::class, 'create'])->name('assign.create');
                        Route::post('/{courseInstance}/assign', [AssignedCustoomerservicesAgentController::class, 'assign'])->name('assign.store');
                        Route::post('/{courseInstance}/unassign/{agentId}', [AssignedCustoomerservicesAgentController::class, 'unassign'])->name('assign.unassign');
                        Route::post('/{courseInstance}/reactivate/{agentId}', [AssignedCustoomerservicesAgentController::class, 'reactivate'])->name('assign.reactivate');
                        Route::get('/agents/list', [AssignedCustoomerservicesAgentController::class, 'agentsList'])->name('agents.list');
                        Route::post('/bulk-assign', [AssignedCustoomerservicesAgentController::class, 'bulkAssign'])->name('bulk-assign');
                    });

                Route::prefix('admin/customer-services/student-installments')
                    ->name('student-installments.')
                    ->controller(StudentInstallmentPaymentController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/course/{courseInstance}', 'courseStudents')->name('course-students');
                        Route::get('/{installment}', 'show')->whereUuid('installment')->name('show');
                        Route::get('/{installment}/pay', 'pay')->whereUuid('installment')->name('pay');
                        Route::post('/{installment}/process', 'processPayment')->whereUuid('installment')->name('process');
                        Route::get('/student/{student}/payments', 'studentPayments')->whereUuid('student')->name('student-payments');
                        Route::post('/student/{student}/bulk-pay', 'bulkPay')->whereUuid('student')->name('bulk-pay');
                        Route::put('/{installment}/status', 'updateStatus')->whereUuid('installment')->name('update-status');
                        Route::get('/export', 'export')->name('export');
                    });

                Route::prefix('admin/customer-services/student-financial-profile')
                    ->name('student-financial-profile.')
                    ->middleware(['auth:admin', 'check.permission:view_customer_services_student_payments'])
                    ->group(function () {
                        Route::get('/student', [StudentFinancialProfileController::class, 'studentsIndex'])->name('studentsIndex');
                        Route::get('/{studentId}/transfer/{transferId}', [StudentFinancialProfileController::class, 'showTransfer'])->name('show-transfer');
                        Route::get('/{studentId}', [StudentFinancialProfileController::class, 'show'])->name('show');
                        Route::get('/{studentId}/payment-history', [StudentFinancialProfileController::class, 'paymentHistory'])->name('payment-history');
                        Route::get('/{studentId}/installment/{installmentId}', [StudentFinancialProfileController::class, 'installmentDetails'])->name('installment-details');
                        Route::get('/{studentId}/export', [StudentFinancialProfileController::class, 'exportReport'])->name('export');
                    });

                Route::prefix('admin/customer-services/payment-assistance')
                    ->name('payment-assistance.')
                    ->middleware(['auth:admin'])
                    ->group(function () {
                        Route::get('/', [PaymentAssistanceRequestController::class, 'index'])->name('index');
                        Route::get('/create/{studentId}', [PaymentAssistanceRequestController::class, 'create'])->name('create');
                        Route::post('/store', [PaymentAssistanceRequestController::class, 'store'])->name('store');
                        Route::get('/{requestId}', [PaymentAssistanceRequestController::class, 'show'])->name('show');
                        Route::post('/{requestId}/review', [PaymentAssistanceRequestController::class, 'review'])->name('review');
                        Route::post('/{requestId}/implement', [PaymentAssistanceRequestController::class, 'implement'])->name('implement');
                    });

                Route::prefix('admin/customer-services/payment-reminders')
                    ->name('payment-reminders.')
                    ->middleware(['auth:admin', 'check.permission:send_payment_reminders'])
                    ->group(function () {
                        Route::get('/students', [PaymentReminderController::class, 'studentsList'])->name('students-list');
                        Route::get('/create/{studentId}', [PaymentReminderController::class, 'create'])->name('create');
                        Route::post('/send', [PaymentReminderController::class, 'send'])->name('send');
                        Route::get('/', [PaymentReminderController::class, 'index'])->name('index');
                        Route::get('/{reminderId}', [PaymentReminderController::class, 'show'])->name('show');
                        Route::post('/{reminderId}/retry', [PaymentReminderController::class, 'retry'])->name('retry');
                        Route::post('/{reminderId}/status', [PaymentReminderController::class, 'updateStatus'])->name('status.update');
                    });

                Route::prefix('admin/customer-services/payment-receipts')
                    ->name('payment-receipts.')
                    ->middleware(['auth:admin', 'check.permission:send_payment_reminders'])
                    ->controller(PaymentReceiptEmailController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/students', 'studentsList')->name('students-list');
                        Route::get('/student/{studentId}/create', 'createReceipt')->name('create');
                        Route::post('/send/{studentId}/{installmentId?}', 'sendReceipt')->name('send');
                        Route::get('/student/{studentId}/history', 'receiptHistory')->name('history');
                        Route::get('/{receiptId}', 'show')->name('show');
                        Route::post('/{receiptId}/resend', 'resend')->name('resend');
                        Route::post('/{receiptId}/status', 'updateStatus')->name('status.update');
                        Route::get('/export', 'export')->name('export');
                    });

                Route::get('/customer-financial-profile', [CustomerServicesController::class, 'CustomerFinancialProfile'])->name('customer-financial-profile')
                    ->middleware('check.permission:view_customer_financial_profile');
                Route::get('/request-status-tracker', [CustomerServicesController::class, 'RequestStatusTracker'])->name('request-status-tracker')
                    ->middleware('check.permission:track_requests');
                Route::get('/view-payment-policies', [CustomerServicesController::class, 'ViewPaymentPolicies'])->name('view-payment-policies')
                    ->middleware('check.permission:view_payment_policies');
                Route::get('/send-payment-reminder', [CustomerServicesController::class, 'SendPaymentReminder'])->name('send-payment-reminder')
                    ->middleware('check.permission:send_payment_reminders');
                Route::get('/submit-financial-escalation', [CustomerServicesController::class, 'SubmitFinancialEscalation'])->name('submit-financial-escalation')
                    ->middleware('check.permission:submit_financial_escalations');
                Route::get('/request-scholarship-preliminary', [CustomerServicesController::class, 'RequestScholarshipPreliminary'])->name('request-scholarship-preliminary')
                    ->middleware('check.permission:request_scholarships');
                Route::get('/request-receipt-reissue', [CustomerServicesController::class, 'RequestReceiptReissue'])->name('request-receipt-reissue')
                    ->middleware('check.permission:request_receipt_reissue');
                Route::get('/add-new-student', [CustomerServicesController::class, 'AddNewStudent'])->name('add-new-student')
                    ->middleware('check.permission:add_new_students');
                Route::get('/satisfaction-survey', [CustomerServicesController::class, 'SatisfactionSurvey'])->name('satisfaction-survey')
                    ->middleware('check.permission:manage_surveys');
                Route::get('/complaints', [CustomerServicesController::class, 'complaints'])->name('complaints')
                    ->middleware('check.permission:view_complaints');
                Route::get('/view-e-contract', [CustomerServicesController::class, 'ViewEContract'])->name('view-e-contract')
                    ->middleware('check.permission:view_e_contracts');
                Route::get('/agent-performance', [CustomerServicesController::class, 'AgentPerformance'])->name('agent-performance')
                    ->middleware('check.permission:view_agent_performance');
                Route::get('/knowledge-base', [CustomerServicesController::class, 'KnowledgeBase'])->name('knowledge-base')
                    ->middleware('check.permission:access_knowledge_base');
            });

        // About Us (Admin)
        Route::prefix('admin/about')
            ->middleware(['check.permission:view_about_us'])
            ->name('about.')
            ->group(function () {
                Route::get('/', [AboutUsController::class, 'index'])->name('index');
                Route::get('/create', [AboutUsController::class, 'create'])->name('create')
                    ->middleware('check.permission:create_about_us');
                Route::post('/', [AboutUsController::class, 'store'])->name('store')
                    ->middleware('check.permission:create_about_us');
                Route::get('/search', [AboutUsController::class, 'createEditABOUT'])->name('edit-search');
                Route::get('/{id}/edit', [AboutUsController::class, 'editInfo'])->name('edit')
                    ->middleware('check.permission:edit_about_us');
                Route::put('/{id}', [AboutUsController::class, 'update'])->name('update')
                    ->middleware('check.permission:edit_about_us');
                Route::delete('/{id}', [AboutUsController::class, 'destroy'])->name('destroy')
                    ->middleware('check.permission:delete_about_us');
            });

        // About Titles
        Route::prefix('about-titels')
            ->middleware(['check.permission:view_about_titles'])
            ->group(function () {
                Route::get('/', [AboutTitelsController::class, 'index'])->name('aboutTitel.index');
                Route::get('/create', [AboutTitelsController::class, 'create'])->name('aboutTitel.create')
                    ->middleware('check.permission:create_about_title');
                Route::post('/', [AboutTitelsController::class, 'store'])->name('aboutTitel.store')
                    ->middleware('check.permission:create_about_title');
                Route::get('/{aboutTitel}/edit', [AboutTitelsController::class, 'edit'])->name('aboutTitel.edit')
                    ->middleware('check.permission:edit_about_title');
                Route::put('/{aboutTitel}', [AboutTitelsController::class, 'update'])->name('aboutTitel.update')
                    ->middleware('check.permission:edit_about_title');
                Route::delete('/{aboutTitel}', [AboutTitelsController::class, 'destroy'])->name('aboutTitel.destroy')
                    ->middleware('check.permission:delete_about_title');
            });

        // Company Info
        Route::prefix('company-info')
            ->middleware(['check.permission:view_company_info'])
            ->group(function () {
                Route::get('/', [settingsController::class, 'index'])->name('company-info.index');
                Route::get('/edit', [settingsController::class, 'edit'])->name('company-info.edit')
                    ->middleware('check.permission:edit_company_info');
                Route::put('/update', [settingsController::class, 'update'])->name('company-info.update')
                    ->middleware('check.permission:edit_company_info');
            });

        // ========================================
        // ✅ Courses & Related - ✅ تم تصحيح مسارات Lectures
        // ========================================
        Route::prefix('admin')->group(function () {

            Route::resource('CourseType', CoursesTypesController::class)
                ->middleware([
                    'index' => 'check.permission:view_course_types',
                    'create' => 'check.permission:create_course_type',
                    'store' => 'check.permission:create_course_type',
                    'edit' => 'check.permission:edit_course_type',
                    'update' => 'check.permission:edit_course_type',
                    'destroy' => 'check.permission:delete_course_type',
                ])
                ->names([
                    'index' => 'CourseType.index',
                    'create' => 'CourseType.create',
                    'store' => 'CourseType.store',
                    'edit' => 'CourseType.edit',
                    'update' => 'CourseType.update',
                    'destroy' => 'CourseType.destroy',
                ]);

            Route::resource('Rooms', RoomsController::class)
                ->middleware([
                    'index' => 'check.permission:view_rooms',
                    'create' => 'check.permission:create_room',
                    'store' => 'check.permission:create_room',
                    'edit' => 'check.permission:edit_room',
                    'update' => 'check.permission:edit_room',
                    'destroy' => 'check.permission:delete_room',
                ])
                ->names([
                    'index' => 'Rooms.index',
                    'create' => 'Rooms.create',
                    'store' => 'Rooms.store',
                    'edit' => 'Rooms.edit',
                    'update' => 'Rooms.update',
                    'destroy' => 'Rooms.destroy',
                ]);

            Route::resource('courses', CourseController::class)
                ->middleware([
                    'index' => 'check.permission:view_courses',
                    'create' => 'check.permission:create_course',
                    'store' => 'check.permission:create_course',
                    'edit' => 'check.permission:edit_course',
                    'update' => 'check.permission:edit_course',
                    'destroy' => 'check.permission:delete_course',
                ])
                ->names([
                    'index' => 'courses.index',
                    'create' => 'courses.create',
                    'store' => 'courses.store',
                    'edit' => 'courses.edit',
                    'update' => 'courses.update',
                    'destroy' => 'courses.destroy',
                ]);

            Route::resource('Instructors', InstructorController::class)
                ->middleware([
                    'index' => 'check.permission:view_instructors',
                    'create' => 'check.permission:create_instructor',
                    'store' => 'check.permission:create_instructor',
                    'edit' => 'check.permission:edit_instructor',
                    'update' => 'check.permission:edit_instructor',
                    'destroy' => 'check.permission:delete_instructor',
                ])
                ->names([
                    'index' => 'instructors.index',
                    'create' => 'instructors.create',
                    'store' => 'instructors.store',
                    'edit' => 'instructors.edit',
                    'update' => 'instructors.update',
                    'destroy' => 'instructors.destroy',
                ]);

            // ✅ ============================================
            // ✅ مسارات إدارة محاضرات الكورسات (Lectures) - ✅ تم التصحيح
            // ✅ ============================================
            Route::prefix('customer-services/lectures')
                ->name('lectures.')
                ->middleware(['check.permission:view_lectures'])
                ->group(function () {

                    // عرض قائمة محاضرات كورس معين
                    Route::get('/course-instance/{courseInstanceId}', [LectureController::class, 'index'])
                        ->name('index')
                        ->middleware('check.permission:view_lectures');

                    // مزامنة طلاب المحاضرة
                    Route::post('/{lectureId}/sync-students', [LectureController::class, 'syncStudents'])
                        ->name('sync-students')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:edit_lectures');

                    // إنشاء محاضرة جديدة
                    Route::get('/course-instance/{courseInstanceId}/create', [LectureController::class, 'create'])
                        ->name('create')
                        ->middleware('check.permission:create_lectures');

                    Route::post('/course-instance/{courseInstanceId}', [LectureController::class, 'store'])
                        ->name('store')
                        ->middleware('check.permission:create_lectures');

                    // عرض تفاصيل محاضرة
                    Route::get('/{lectureId}', [LectureController::class, 'show'])
                        ->name('show')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:view_lectures');

                    // صفحة تعديل محاضرة
                    Route::get('/edit/{lectureId}', [LectureController::class, 'edit'])
                        ->name('edit')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:view_lectures');

                    // تحديث بيانات محاضرة
                    Route::put('/{lectureId}', [LectureController::class, 'update'])
                        ->name('update')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:edit_lectures');

                    // حذف محاضرة
                    Route::delete('/{lectureId}', [LectureController::class, 'destroy'])
                        ->name('destroy')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:delete_lectures');

                    // استعادة محاضرة
                    Route::post('/{lectureId}/restore', [LectureController::class, 'restore'])
                        ->name('restore')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:restore_lectures');

                    // ==================== إدارة الحضور ====================
                    Route::post('/{lectureId}/confirm-attendance', [LectureController::class, 'confirmAttendance'])
                        ->name('attendance.confirm')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:manage_attendance');

                    Route::put('/{lectureId}/attendance/{trackingId}', [LectureController::class, 'updateAttendance'])
                        ->name('attendance.update')
                        ->whereUuid(['lectureId', 'trackingId'])
                        ->middleware('check.permission:manage_attendance');

                    Route::post('/{lectureId}/bulk-attendance', [LectureController::class, 'bulkAttendance'])
                        ->name('attendance.bulk')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:manage_attendance');

                    // ==================== إدارة الواجبات ====================
                    Route::post('/{lectureId}/submit-assignment', [LectureController::class, 'submitAssignment'])
                        ->name('assignments.submit')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:submit_assignments');

                    Route::put('/{lectureId}/assignments/{trackingId}/grade', [LectureController::class, 'gradeAssignment'])
                        ->name('assignments.grade')
                        ->whereUuid(['lectureId', 'trackingId'])
                        ->middleware('check.permission:grade_assignments');

                    Route::get('/{lectureId}/assignments/{trackingId}/download', [LectureController::class, 'downloadAssignment'])
                        ->name('assignments.download')
                        ->whereUuid(['lectureId', 'trackingId'])
                        ->middleware('check.permission:view_assignments');

                    // ==================== التقارير ====================
                    Route::get('/{lectureId}/report', [LectureController::class, 'getLectureReport'])
                        ->name('report')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:view_Lecture_reports');

                    Route::get('/{lectureId}/report/export', [LectureController::class, 'exportLectureReport'])
                        ->name('report.export')
                        ->whereUuid('lectureId')
                        ->middleware('check.permission:export_Lecture_reports');

                }); // ← نهاية مجموعة lectures

            // مسار عام لتأكيد الحضور عبر رابط الإيميل
            Route::post('/public/lectures/{lectureId}/confirm-attendance', [LectureController::class, 'confirmAttendance'])
                ->name('public.lectures.attendance.confirm')
                ->whereUuid('lectureId')
                ->middleware('throttle:10,1');

            Route::resource('CourseInstances', CourseInstanceController::class)
                ->middleware([
                    'index' => 'check.permission:view_course_instances',
                    'create' => 'check.permission:create_course_instance',
                    'store' => 'check.permission:create_course_instance',
                    'edit' => 'check.permission:edit_course_instance',
                    'update' => 'check.permission:edit_course_instance',
                    'destroy' => 'check.permission:delete_course_instance',
                ])
                ->names([
                    'index' => 'course-instances.index',
                    'create' => 'course-instances.create',
                    'store' => 'course-instances.store',
                    'edit' => 'course-instances.edit',
                    'update' => 'course-instances.update',
                    'destroy' => 'course-instances.destroy',
                ]);
        });

        // Our Mission & Vision
        Route::prefix('admin')->group(function () {
            Route::resource('ourmission', OurMissionController::class)
                ->middleware([
                    'index' => 'check.permission:view_missions',
                    'create' => 'check.permission:create_mission',
                    'store' => 'check.permission:create_mission',
                    'edit' => 'check.permission:edit_mission',
                    'update' => 'check.permission:edit_mission',
                    'destroy' => 'check.permission:delete_mission',
                ])
                ->names([
                    'index' => 'ourmission.index',
                    'create' => 'ourmission.create',
                    'store' => 'ourmission.store',
                    'edit' => 'ourmission.edit',
                    'update' => 'ourmission.update',
                    'destroy' => 'ourmission.destroy',
                ]);

            Route::resource('ourmission-titels', OurMissionTitelsController::class)
                ->middleware([
                    'index' => 'check.permission:view_mission_titles',
                    'create' => 'check.permission:create_mission_title',
                    'store' => 'check.permission:create_mission_title',
                    'edit' => 'check.permission:edit_mission_title',
                    'update' => 'check.permission:edit_mission_title',
                    'destroy' => 'check.permission:delete_mission_title',
                ])
                ->names([
                    'index' => 'ourmissionTitel.index',
                    'create' => 'ourmissionTitel.create',
                    'store' => 'ourmissionTitel.store',
                    'edit' => 'ourmissionTitel.edit',
                    'update' => 'ourmissionTitel.update',
                    'destroy' => 'ourmissionTitel.destroy',
                ]);

            Route::resource('ourvision-titels', OurvisionTitelsController::class)
                ->middleware([
                    'index' => 'check.permission:view_vision_titles',
                    'create' => 'check.permission:create_vision_title',
                    'store' => 'check.permission:create_vision_title',
                    'edit' => 'check.permission:edit_vision_title',
                    'update' => 'check.permission:edit_vision_title',
                    'destroy' => 'check.permission:delete_vision_title',
                ])
                ->names([
                    'index' => 'ourvisionTitel.index',
                    'create' => 'ourvisionTitel.create',
                    'store' => 'ourvisionTitel.store',
                    'edit' => 'ourvisionTitel.edit',
                    'update' => 'ourvisionTitel.update',
                    'destroy' => 'ourvisionTitel.destroy',
                ]);

            Route::resource('ourvision', OurvisionController::class)
                ->middleware([
                    'index' => 'check.permission:view_visions',
                    'create' => 'check.permission:create_vision',
                    'store' => 'check.permission:create_vision',
                    'edit' => 'check.permission:edit_vision',
                    'update' => 'check.permission:edit_vision',
                    'destroy' => 'check.permission:delete_vision',
                ])
                ->names([
                    'index' => 'ourvision.index',
                    'create' => 'ourvision.create',
                    'store' => 'ourvision.store',
                    'edit' => 'ourvision.edit',
                    'update' => 'ourvision.update',
                    'destroy' => 'ourvision.destroy',
                ]);
        });

        // Program Stages
        Route::prefix('admin')
            ->middleware(['check.permission:view_program_stages'])
            ->group(function () {
                Route::get('/program-stages', [ProgramStageController::class, 'indexView'])->name('program-stages.index');
                Route::get('/program-stages/create', [ProgramStageController::class, 'createView'])->name('program-stages.create')
                    ->middleware('check.permission:create_program_stage');
                Route::get('/program-stages/{programStage}/edit', [ProgramStageController::class, 'editView'])->name('program-stages.edit')
                    ->middleware('check.permission:edit_program_stage');
                Route::patch('/program-stages/{programStage}/toggle-status', [ProgramStageController::class, 'toggleStatus'])
                    ->name('admin.program-stages.toggle-status')
                    ->middleware('check.permission:toggle_program_stage_status');
                Route::post('/program-stages/reorder', [ProgramStageController::class, 'reorder'])
                    ->name('admin.program-stages.reorder')
                    ->middleware('check.permission:reorder_program_stages');
            });

        // إدارة برامج الكورسات
        Route::prefix('course-instances/{courseInstance}/programs')
            ->name('course-programs.')
            ->controller(CourseProgramController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/create-stage', 'createStage')->name('create-stage');
                Route::post('/', 'store')->name('store');
                Route::put('/{stage}', 'update')->name('update');
                Route::delete('/{stage}', 'destroy')->name('destroy');
                Route::post('/reorder', 'reorder')->name('reorder');
                Route::post('/{stage}/start', 'startStage')->name('start');
                Route::post('/{stage}/complete', 'completeStage')->name('complete');
                Route::post('/{stage}/delay', 'markAsDelayed')->name('delay');
                Route::post('/{stage}/reset', 'resetStage')->name('reset');
                Route::post('/add-all', 'addAllStages')->name('add-all');
            });

        // Enrollment (Admin View)
        Route::prefix('admin')->group(function () {
            Route::get('/enrollments/{enrollment}', function ($id) {
                $enrollment = \App\Models\Enrollment::with('student', 'courseInstance.course')->findOrFail($id);
                return view('admin.enrollments.show', compact('enrollment'));
            })->name('admin.enrollments.show')
                ->middleware('check.permission:view_enrollments');
        });

        // Messages (Contact Form Admin)
        Route::prefix('messages')
            ->middleware(['check.permission:view_messages'])
            ->group(function () {
                Route::get('/', [ContactController::class, 'index'])->name('messages.index');
                Route::put('/{message}/status', [ContactController::class, 'updateStatus'])
                    ->name('messages.update-status')
                    ->middleware('check.permission:update_message_status');
            });

        // Team Management
        Route::prefix('team')
            ->middleware(['check.permission:view_team'])
            ->group(function () {
                Route::get('/', [OurTeamController::class, 'index'])->name('team.index');
                Route::get('/create', [OurTeamController::class, 'create'])->name('team.create')
                    ->middleware('check.permission:create_team_member');
                Route::post('/', [OurTeamController::class, 'store'])->name('team.store')
                    ->middleware('check.permission:create_team_member');
                Route::get('/edit', [OurTeamController::class, 'editteam'])->name('team.edit');
                Route::get('/search', [OurTeamController::class, 'search'])->name('team.search');
                Route::get('/{id}/edit', [OurTeamController::class, 'Editupdate'])->name('team.edit-item')
                    ->middleware('check.permission:edit_team_member');
                Route::put('/{id}', [OurTeamController::class, 'update'])->name('team.update')
                    ->middleware('check.permission:edit_team_member');
                Route::delete('/{id}', [OurTeamController::class, 'destroy'])->name('team.destroy')
                    ->middleware('check.permission:delete_team_member');
            });

        // Our Services
        Route::prefix('services')
            ->middleware(['check.permission:view_services'])
            ->group(function () {
                Route::get('/', [OurServicesController::class, 'index'])->name('services.index');
                Route::get('/create', [OurServicesController::class, 'create'])->name('services.create')
                    ->middleware('check.permission:create_service');
                Route::post('/', [OurServicesController::class, 'store'])->name('services.store')
                    ->middleware('check.permission:create_service');
                Route::get('/{service}/edit', [OurServicesController::class, 'edit'])->name('services.edit')
                    ->middleware('check.permission:edit_service');
                Route::put('/{service}', [OurServicesController::class, 'update'])->name('services.update')
                    ->middleware('check.permission:edit_service');
                Route::delete('/{service}', [OurServicesController::class, 'destroy'])->name('services.destroy')
                    ->middleware('check.permission:delete_service');
            });
    });

    // === ✅ مسارات عامة (واجهة الزوار)
    Route::get('/', [SiteController::class, 'index'])->name('home');

    Route::get('/aboutus', function (Request $request) {
        $services = \App\Models\OurServices::all();
        $Enshipateam = \App\Models\OurTeam::all();
        $aboutustitels = \App\Models\AboutTitel::all();
        $features = \App\Models\AboutUs::orderBy('order')->get();
        $settings = \App\Models\Settings::first();
        return view('aboutus', compact('Enshipateam', 'services', 'aboutustitels', 'features', 'settings'));
    })->name('aboutus');

    Route::get('/contact', function () {
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('contact', compact('settings'));
    })->name('contact');

    Route::get('/courses', [SiteController::class, 'courses'])->name('courses');

    Route::get('/register/{instanceId}', [CoursesEnrollmentController::class, 'StudentRegisteration'])
        ->whereUuid('instanceId')
        ->name('student.registeration');

    Route::get('/{courseSlug}/{instanceId}', [CourseInstanceController::class, 'showCoursescoDetailz'])
        ->whereUuid('instanceId')
        ->name('courses.detailz');

    Route::get('/{typeSlug}/{courseSlug}', [CourseController::class, 'showCoursesDetailsForRegisteration'])
        ->name('courses.student.showCourseDetails');

    Route::get('/{typeSlug}', [CoursesTypesController::class, 'showCoursesForRegisteration'])
        ->name('courses.student.show');

    Route::post('/enroll', [SiteController::class, 'storeEnrollment'])->name('frontend.enroll.store');

    Route::post('/contact', [ContactController::class, 'store'])
        ->name('storeContact')
        ->middleware('throttle:3,10');
});

// Error Pages
Route::get('403-error', function (Illuminate\Http\Request $request) {
    return response()->view('errors.403', [
        'requiredPermission' => $request->get('permission'),
        'userPermissions' => auth()->guard('admin')->user()?->getAllPermissions()?->pluck('name') ?? collect(),
        'currentUserRole' => auth()->guard('admin')->user()?->roles?->first()?->name ?? null,
        'requestedUrl' => $request->get('url', url()->previous()),
    ], 403);
})->name('error.403');

Route::get('419-error', function () {
    return response()->view('errors.419', [], 419);
})->name('error.419');

// API للحصول على معلومات الميزانية
Route::get('/api/departments/{department}/budget', function ($departmentId) {
    $department = \App\Models\Department::findOrFail($departmentId);
    $childrenTotal = $department->children()->sum('budget_allocated');
    $available = $department->budget_allocated - $childrenTotal;
    return response()->json([
        'budget_allocated' => $department->budget_allocated,
        'children_total' => $childrenTotal,
        'available' => max(0, $available)
    ]);
})->middleware('auth:admin');
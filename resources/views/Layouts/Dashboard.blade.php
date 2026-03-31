<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>ENSKIPA - {{ __('sidebar.hr_dashboard_title') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
<link rel="icon" href="{{ asset('dist/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
<!-- WebFont -->
<script src="{{ asset('dist/js/plugin/webfont/webfont.min.js') }}"></script>
<script>
WebFont.load({
google: { families: ["Public Sans:300,400,500,600,700"] },
custom: {
families: [
"Font Awesome 5 Solid",
"Font Awesome 5 Regular",
"Font Awesome 5 Brands",
"simple-line-icons",
],
urls: ["{{ asset('dist/css/fonts.min.css') }}"],
},
active: function () {
sessionStorage.fonts = true;
},
});
</script>
@php
$locale = app()->getLocale();
// استخدام البيانات من View Composer
$currentUser = $layoutData['current_user'] ?? null;
$settings = $layoutData['settings'] ?? null;
$unreadNotifications = $layoutData['unread_notifications'] ?? 0;
@endphp
<!-- CSS Files -->
@if($locale == 'en')
<link rel="stylesheet" href="{{ asset('dist/css/en/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/en/plugins.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/en/kaiadmin.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/en/demo.css') }}" />
@else
<link rel="stylesheet" href="{{ asset('dist/css/ar/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/ar/plugins.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/ar/kaiadmin.min.css') }}" />
<link rel="stylesheet" href="{{ asset('dist/css/ar/demo.css') }}" />
@endif
</head>
<body>
<div class="wrapper">
<!-- Unified Dynamic Sidebar with Full Localization Support -->
<div class="sidebar" data-background-color="dark">
<div class="sidebar-logo">
<div class="logo-header" data-background-color="dark">
@if(auth('admin')->user()->can('access_accounting_dashboard'))
<a href="{{ route('accounting.dashboard') }}" class="logo">
@elseif(auth('admin')->user()->can('access_customer_services_dashboard'))
<a href="{{ route('customer-services.customer-financial-profile') }}" class="logo">
@elseif(auth('admin')->user()->can('access_hr_dashboard'))
<a href="{{ route('HR.manager.dashboard') }}" class="logo">
@elseif(auth('admin')->user()->can('access_sales_manager_dashboard'))
<a href="{{ route('sales.manager.dashboard') }}" class="logo">
@elseif(auth('admin')->user()->can('access_sales_agent_dashboard'))
<a href="{{ route('sales.agent.dashboard') }}" class="logo">
@else
<a href="{{ route('admin.profile.show') }}" class="logo">
@endif
<img src="{{ asset($settings->logo_light ?? 'dist/img/kaiadmin/logo_light.svg') }}"
alt="{{ __('sidebar.app_name') }}"
class="navbar-brand" height="50">
</a>
<div class="nav-toggle">
<button class="btn btn-toggle toggle-sidebar">
<i class="gg-menu-right"></i>
</button>
<button class="btn btn-toggle sidenav-toggler">
<i class="gg-menu-left"></i>
</button>
</div>
<button class="topbar-toggler more">
<i class="gg-more-vertical-alt"></i>
</button>
</div>
</div>
<div class="sidebar-wrapper scrollbar scrollbar-inner">
<div class="sidebar-content">
<ul class="nav nav-secondary">
{{-- ==================== DASHBOARD ==================== --}}
@if(auth('admin')->user()->can('access_accounting_dashboard'))
<li class="nav-item {{ request()->routeIs('accounting.dashboard') ? 'active' : '' }}">
<a href="{{ route('accounting.dashboard') }}">
<i class="fas fa-home"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@elseif(auth('admin')->user()->can('access_customer_services_dashboard'))
<li class="nav-item {{ request()->routeIs('customer-services.customer-financial-profile') ? 'active' : '' }}">
<a href="{{ route('customer-services.customer-financial-profile') }}">
<i class="fas fa-home"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@elseif(auth('admin')->user()->can('access_hr_dashboard'))
<li class="nav-item {{ request()->routeIs('HR.manager.dashboard') ? 'active' : '' }}">
<a href="{{ route('HR.manager.dashboard') }}">
<i class="fas fa-home"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@elseif(auth('admin')->user()->can('access_sales_manager_dashboard'))
<li class="nav-item {{ request()->routeIs('sales.manager.dashboard') ? 'active' : '' }}">
<a href="{{ route('sales.manager.dashboard') }}">
<i class="fas fa-home"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@elseif(auth('admin')->user()->can('access_sales_agent_dashboard'))
<li class="nav-item {{ request()->routeIs('sales.agent.dashboard') ? 'active' : '' }}">
<a href="{{ route('sales.agent.dashboard') }}">
<i class="fas fa-home"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@endif

{{-- ==================== ACCOUNTING & FINANCE BLOCK ==================== --}}
@if(
auth('admin')->user()->can('access_accounting_dashboard') ||
auth('admin')->user()->can('view_students_enrollments') ||
auth('admin')->user()->can('manage_payment_policies') ||
auth('admin')->user()->can('manage_financial_assessments') ||
auth('admin')->user()->can('manage_financial_plans') ||
auth('admin')->user()->can('view_payments') ||
auth('admin')->user()->can('view_student_payments') ||
auth('admin')->user()->can('manage_installments') ||
auth('admin')->user()->can('view_financial_reports') ||
auth('admin')->user()->can('access_audit_logs') ||
auth('admin')->user()->can('view_revenue') ||
auth('admin')->user()->can('manage_accounting_settings') ||
auth('admin')->user()->can('manage_scholarships') ||
auth('admin')->user()->can('process_refunds') ||
auth('admin')->user()->can('manage_payroll') ||
auth('admin')->user()->can('view_accounting_employees') ||
auth('admin')->user()->can('generate_invoices') ||
auth('admin')->user()->can('view_monthly_statements') ||
auth('admin')->user()->can('view_payroll_reports') ||
auth('admin')->user()->can('manage_employee_loans') ||
auth('admin')->user()->can('manage_commissions') ||
auth('admin')->user()->can('view_escalations')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.accounting_finance') }}</h4>
</li>

{{-- Dashboard --}}
@can('access_accounting_dashboard')
<li class="nav-item {{ request()->routeIs('accounting.dashboard') ? 'active' : '' }}">
<a href="{{ route('accounting.dashboard') }}">
<i class="fas fa-tachometer-alt"></i>
<p>{{ __('sidebar.dashboard') }}</p>
</a>
</li>
@endcan

{{-- Student Management Sub-Block --}}
@if(
auth('admin')->user()->can('view_students_enrollments') ||
auth('admin')->user()->can('view_escalations') ||
auth('admin')->user()->can('manage_scholarships') ||
auth('admin')->user()->can('process_refunds')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.student_management') }}</h4>
</li>
@can('view_students_enrollments')
<li class="nav-item {{ request()->routeIs('accounting.students.enrollments.*') ? 'active' : '' }}">
<a href="{{ route('accounting.students.enrollments.index') }}">
<i class="fas fa-user-graduate"></i>
<p>{{ __('sidebar.student_enrollments') }}</p>
@if(isset($pendingEnrollments) && $pendingEnrollments > 0)
<span class="badge badge-warning">{{ $pendingEnrollments }}</span>
@endif
</a>
</li>
@endcan
@endif

{{-- Payments & Installments Sub-Block --}}
@if(
auth('admin')->user()->can('view_payments') ||
auth('admin')->user()->can('view_student_payments') ||
auth('admin')->user()->can('manage_installments')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.payments_installments') }}</h4>
</li>
@endif

{{-- Financial Policies Sub-Block --}}
@if(
auth('admin')->user()->can('manage_payment_policies') ||
auth('admin')->user()->can('manage_financial_assessments') ||
auth('admin')->user()->can('manage_financial_plans')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.financial_policies') }}</h4>
</li>
@can('manage_payment_policies')
<li class="nav-item {{ request()->routeIs('accounting.finance.payment-policies.*') ? 'active' : '' }}">
<a href="{{ route('accounting.finance.payment-policies.index') }}">
<i class="fas fa-file-contract"></i>
<p>{{ __('sidebar.payment_policies') }}</p>
</a>
</li>
@endcan
@can('manage_financial_assessments')
<li class="nav-item {{ request()->routeIs('accounting.finance.financial-assessments.*') ? 'active' : '' }}">
<a href="{{ route('accounting.finance.financial-assessments.index') }}">
<i class="fas fa-file-medical"></i>
<p>{{ __('sidebar.financial_assessments') }}</p>
@if(isset($pendingAssessments) && $pendingAssessments > 0)
<span class="badge badge-warning">{{ $pendingAssessments }}</span>
@endif
</a>
</li>
@endcan
@can('manage_financial_plans')
<li class="nav-item {{ request()->routeIs('accounting.finance.financial-plans.*') ? 'active' : '' }}">
<a href="{{ route('accounting.finance.financial-plans.index') }}">
<i class="fas fa-chart-line"></i>
<p>{{ __('sidebar.financial_plans') }}</p>
</a>
</li>
@endcan
@endif

{{-- Accounting Settings Sub-Block --}}
@if(
auth('admin')->user()->can('manage_accounting_settings') ||
auth('admin')->user()->can('access_scholarships_dashboard') ||
auth('admin')->user()->can('accept_lead_payment_policy') ||
auth('admin')->user()->can('view_wallets') ||
auth('admin')->user()->can('Transferred_funds_management')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.settings') }}</h4>
</li>
@can('manage_accounting_settings')
<li class="nav-item {{ request()->routeIs('accounting.finance.payment-policies.index') ? 'active' : '' }}">
<a href="{{ route('accounting.finance.payment-policies.index') }}">
<i class="fas fa-cog"></i>
<p>{{ __('sidebar.payment_settings') }}</p>
</a>
</li>
@endcan
@can('access_scholarships_dashboard')
<li class="nav-item {{ request()->routeIs('accounting.scholarships.programs.index') ? 'active' : '' }}">
<a href="{{ route('accounting.scholarships.programs.index') }}">
<i class="fas fa-cog"></i>
<p>{{ __('sidebar.scholarship_programs') }}</p>
</a>
</li>
@endcan
@can('accept_lead_payment_policy')
<li class="nav-item {{ request()->routeIs('accounting.lead-payment-policies.index') ? 'active' : '' }}">
<a href="{{ route('accounting.lead-payment-policies.index') }}">
<i class="fas fa-cog"></i>
<p>{{ __('sidebar.lead_payment_policies') }}</p>
</a>
</li>
@endcan
@can('view_wallets')
<li class="nav-item {{ request()->routeIs('accounting.wallets.index') ? 'active' : '' }}">
<a href="{{ route('accounting.wallets.index') }}">
<i class="fas fa-cog"></i>
<p>{{ __('sidebar.wallets') }}</p>
</a>
</li>
@endcan
@can('Transferred_funds_management')
<li class="nav-item {{ request()->routeIs('accounting.transferred-funds.index') ? 'active' : '' }}">
<a href="{{ route('accounting.transferred-funds.index') }}">
<i class="fas fa-cog"></i>
<p>{{ __('sidebar.transferred_funds') }}</p>
</a>
</li>
@endcan
@endif
@endif

{{-- ==================== CUSTOMER SERVICES BLOCK ==================== --}}
@if(
auth('admin')->user()->can('view_customer_financial_profile') ||
auth('admin')->user()->can('track_requests') ||
auth('admin')->user()->can('send_payment_reminders') ||
auth('admin')->user()->can('submit_financial_escalations') ||
auth('admin')->user()->can('request_scholarships') ||
auth('admin')->user()->can('request_receipt_reissue') ||
auth('admin')->user()->can('view_payment_policies') ||
auth('admin')->user()->can('add_new_students') ||
auth('admin')->user()->can('manage_surveys') ||
auth('admin')->user()->can('view_complaints') ||
auth('admin')->user()->can('view_e_contracts') ||
auth('admin')->user()->can('view_agent_performance') ||
auth('admin')->user()->can('access_knowledge_base')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.customer_service') }}</h4>
</li>
@can('view_customer_profile')
<li class="nav-item {{ request()->routeIs('customer-services.students.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.students.index') }}">
<i class="fas fa-user-graduate"></i>
<p>{{ __('sidebar.view_customer_profile') }}</p>
</a>
</li>
@endcan
@can('view_assigned_agents')
<li class="nav-item {{ request()->routeIs('customer-services.AssignedAgents.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.AssignedAgents.index') }}">
<i class="fas fa-user-graduate"></i>
<p>{{ __('sidebar.assigned_CSagents') }}</p>
</a>
</li>
@endcan
@can('view_assigned_agents')
<li class="nav-item {{ request()->routeIs('customer-services.student-installments.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.student-installments.index') }}">
<i class="fas fa-user-graduate"></i>
<p>{{ __('sidebar.Coursemoney') }}</p>
</a>
</li>
@endcan
@can('view_customer_financial_profile')
<li class="nav-item {{ request()->routeIs('customer-services.student-financial-profile.studentsIndex') ? 'active' : '' }}">
<a href="{{ route('customer-services.student-financial-profile.studentsIndex') }}">
<i class="fas fa-user-graduate"></i>
<p>{{ __('sidebar.student_financial_profile') }}</p>
</a>
</li>
@endcan
@can('track_requests')
<li class="nav-item {{ request()->routeIs('customer-services.payment-assistance.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.payment-assistance.index') }}">
<i class="fas fa-list"></i>
<p>{{ __('sidebar.track_requests') }}</p>
</a>
</li>
@endcan
@can('send_payment_reminders')
<li class="nav-item {{ request()->routeIs('customer-services.payment-reminders.students-list') ? 'active' : '' }}">
<a href="{{ route('customer-services.payment-reminders.students-list') }}">
<i class="fas fa-bell"></i>
<p>{{ __('sidebar.send_payment_reminder') }}</p>
</a>
</li>
@endcan
@can('request_receipt_reissue')
<li class="nav-item {{ request()->routeIs('customer-services.payment-receipts.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.payment-receipts.index') }}">
<i class="fas fa-print"></i>
<p>{{ __('sidebar.request_receipt_reissue') }}</p>
</a>
</li>
@endcan
@can('view_all_students')
<li class="nav-item {{ request()->routeIs('customer-services.studentsrate.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.studentsrate.index') }}">
<i class="fas fa-file-contract"></i>
<p>{{ __('sidebar.studentsrate') }}</p>
</a>
</li>
@endcan
@can('obtaining_a_course_completion_certificate')
<li class="nav-item {{ request()->routeIs('customer-services.coursecompletioncertificate.index') ? 'active' : '' }}">
<a href="{{ route('customer-services.coursecompletioncertificate.index') }}">
<i class="fas fa-file-contract"></i>
<p>{{ __('sidebar.coursecompletioncertificate') }}</p>
</a>
</li>
@endcan
@endif

{{-- ==================== HR MODULES BLOCK ==================== --}}
 
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.internal_hr') }}</h4>
</li>
@can('view_permissions')
<li class="nav-item {{ request()->routeIs('HR.manager.permissions.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.permissions.index') }}">
<i class="fas fa-key"></i>
<p>{{ __('sidebar.permissions') }}</p>
</a>
</li>
@endcan
@can('view_roles')
<li class="nav-item {{ request()->routeIs('HR.manager.roles.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.roles.index') }}">
<i class="fas fa-user-tag"></i>
<p>{{ __('sidebar.roles') }}</p>
</a>
</li>
@endcan
@can('view_hr_admins')
<li class="nav-item {{ request()->routeIs('HR.manager.Admins.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.Admins.index') }}">
<i class="fas fa-user-shield"></i>
<p>{{ __('sidebar.system_admins') }}</p>
</a>
</li>
@endcan
@can('view_departments_teams')
<li class="nav-item {{ request()->routeIs('HR.manager.departments-teams.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.departments-teams.index') }}">
<i class="fas fa-sitemap"></i>
<p>{{ __('sidebar.departments_and_teams') }}</p>
</a>
</li>
@endcan
@can('view_staff')
<li class="nav-item {{ request()->routeIs('HR.manager.staff.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.staff.index') }}">
<i class="fas fa-users"></i>
<p>{{ __('sidebar.staff') }}</p>
</a>
</li>
@endcan
@can('view_attendance_policies')
<li class="nav-item {{ request()->routeIs('HR.manager.attendance-policies.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.attendance-policies.index') }}">
<i class="fas fa-clock me-1"></i>
<p>{{ __('sidebar.attendance_policies') }}</p>
</a>
</li>
@endcan
@can('view_policy_assignments')
<li class="nav-item {{ request()->routeIs('HR.manager.policy-assignments.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.policy-assignments.index') }}">
<i class="fas fa-briefcase me-1"></i>
<p>{{ __('sidebar.policy_assignment') }}</p>
</a>
</li>
@endcan
@can('view_leave_type')
<li class="nav-item {{ request()->routeIs('HR.manager.leave-type.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.leave-type.index') }}">
<i class="fas fa-umbrella-beach me-1"></i>
<p>{{ __('sidebar.leave_type') }}</p>
</a>
</li>
@endcan
@can('view_leave_balance')
<li class="nav-item {{ request()->routeIs('HR.manager.leave-balance.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.leave-balance.index') }}">
<i class="fas fa-balance-scale me-1"></i>
<p>{{ __('sidebar.leave_balance') }}</p>
</a>
</li>
@endcan
@can('view_leave_request')
<li class="nav-item {{ request()->routeIs('HR.manager.leave-request.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.leave-request.index') }}">
<i class="fas fa-calendar-check me-1"></i>
<p>{{ __('sidebar.leave_request') }}</p>
</a>
</li>
@endcan
@can('access_reception_attendance')
<li class="nav-item {{ request()->routeIs('HR.manager.reception.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.reception.scan') }}">
<i class="fas fa-qrcode me-1"></i>
<p>{{ __('sidebar.access_reception_attendance') }}</p>
</a>
</li>
@endcan
@can('view_holidays')
<li class="nav-item {{ request()->routeIs('HR.manager.holidays.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.holidays.index') }}">
<i class="fas fa-calendar-alt me-2 text-primary"></i>
<p>{{ __('sidebar.holidays') }}</p>
</a>
</li>
@endcan
@can('view_overtime')
<li class="nav-item {{ request()->routeIs('HR.manager.overtime.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.overtime.index') }}">
<i class="fas fa-clock me-2 text-warning"></i>
<p>{{ __('sidebar.overtime') }}</p>
</a>
</li>
@endcan
@can('view_attendance_logs')
<li class="nav-item {{ request()->routeIs('HR.manager.attendance-logs.*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.attendance-logs.index') }}">
<i class="fas fa-calendar-check me-2 text-info"></i>
<p>{{ __('sidebar.attendance_logs') }}</p>
</a>
</li>
@endcan
@can('access_payroll')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.structures*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.structures.index') }}">
<i class="fas fa-money-bill-wave me-2 text-success"></i>
<p>{{ __('sidebar.salary_structures') }}</p>
</a>
</li>
@endcan
@can('view_payroll_cycles')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.cycles*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.cycles.index') }}">
<i class="fas fa-sync-alt"></i>
<p>{{ __('sidebar.payroll_cycles') }}</p>
</a>
</li>
@endcan
@can('view_salary_deductions')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.deductions*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.deductions.index') }}">
<i class="fas fa-minus-circle me-2 text-danger"></i>
<p>{{ __('sidebar.deductions') }}</p>
</a>
</li>
@endcan
@can('view_salary_bonuses')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.bonuses*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.bonuses.index') }}">
<i class="fas fa-gift me-2 text-success"></i>
<p>{{ __('sidebar.bonuses') }}</p>
</a>
</li>
@endcan
@can('view_salary_payments')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.payments*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.payments.index') }}">
<i class="fas fa-money-bill-wave"></i>
<p>{{ __('sidebar.payments_hr') }}</p>
</a>
</li>
@endcan
@can('view_payslips')
<li class="nav-item {{ request()->routeIs('HR.manager.payroll.payslips*') ? 'active' : '' }}">
<a href="{{ route('HR.manager.payroll.payslips.index') }}">
<i class="fas fa-file-invoice-dollar"></i>
<p>{{ __('sidebar.payslips') }}</p>
</a>
</li>
@endcan 

{{-- ==================== COURSES & FRONTEND MANAGEMENT BLOCK ==================== --}}
@if(
auth('admin')->user()->can('view_course_types') ||
auth('admin')->user()->can('view_courses') ||
auth('admin')->user()->can('view_course_instances') ||
auth('admin')->user()->can('view_rooms') ||
auth('admin')->user()->can('view_company_info') ||
auth('admin')->user()->can('view_about_us') ||
auth('admin')->user()->can('view_services') ||
auth('admin')->user()->can('view_missions') ||
auth('admin')->user()->can('view_visions') ||
auth('admin')->user()->can('view_team') ||
auth('admin')->user()->can('view_program_stages') ||
auth('admin')->user()->can('view_blogs')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.website_management') }}</h4>
</li>

{{-- Courses Sub-Block --}}
@if(
auth('admin')->user()->can('view_course_types') ||
auth('admin')->user()->can('view_courses') ||
auth('admin')->user()->can('view_course_instances') ||
auth('admin')->user()->can('view_rooms')
)
<li class="nav-item">
<a data-bs-toggle="collapse" href="#coursesManagement">
<i class="fas fa-graduation-cap"></i>
<p>{{ __('sidebar.courses') }}</p>
<span class="caret"></span>
</a>
<div class="collapse {{ request()->routeIs('CourseType.*', 'courses.*', 'course-instances.*', 'Rooms.*') ? 'show' : '' }}" id="coursesManagement">
<ul class="nav nav-collapse">
@can('view_course_types')
<li class="nav-item {{ request()->routeIs('CourseType.*') ? 'active' : '' }}">
<a href="{{ route('CourseType.index') }}"><span class="sub-item">{{ __('sidebar.course_types') }}</span></a>
</li>
@endcan
@can('view_courses')
<li class="nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}">
<a href="{{ route('courses.index') }}"><span class="sub-item">{{ __('sidebar.courses') }}</span></a>
</li>
@endcan
@can('view_course_instances')
<li class="nav-item {{ request()->routeIs('course-instances.*') ? 'active' : '' }}">
<a href="{{ route('course-instances.index') }}"><span class="sub-item">{{ __('sidebar.course_sessions') }}</span></a>
</li>
@endcan
@can('view_rooms')
<li class="nav-item {{ request()->routeIs('Rooms.*') ? 'active' : '' }}">
<a href="{{ route('Rooms.index') }}"><span class="sub-item">{{ __('sidebar.rooms') }}</span></a>
</li>
@endcan
</ul>
</div>
</li>
@endif

{{-- Website Content Sub-Block --}}
@if(
auth('admin')->user()->can('view_company_info') ||
auth('admin')->user()->can('view_about_us') ||
auth('admin')->user()->can('view_services') ||
auth('admin')->user()->can('view_missions') ||
auth('admin')->user()->can('view_visions') ||
auth('admin')->user()->can('view_team') ||
auth('admin')->user()->can('view_program_stages') ||
auth('admin')->user()->can('view_blogs')
)
<li class="nav-item">
<a data-bs-toggle="collapse" href="#frontendContent">
<i class="fas fa-globe"></i>
<p>{{ __('sidebar.website_content') }}</p>
<span class="caret"></span>
</a>
<div class="collapse {{ request()->routeIs('company-info.*', 'about.*', 'services.*', 'ourmission.*', 'ourvision.*', 'team.*', 'program-stages.*', 'blogs.*') ? 'show' : '' }}" id="frontendContent">
<ul class="nav nav-collapse">
@can('view_company_info')
<li class="nav-item {{ request()->routeIs('company-info.*') ? 'active' : '' }}">
<a href="{{ route('company-info.index') }}"><span class="sub-item">{{ __('sidebar.company_info') }}</span></a>
</li>
@endcan
@can('view_about_titles')
<li class="nav-item {{ request()->routeIs('view_about_titles.*') ? 'active' : '' }}">
<a href="{{ route('aboutTitel.index') }}"><span class="sub-item">{{ __('sidebar.about-titels') }}</span></a>
</li>
@endcan
@can('view_about_us')
<li class="nav-item {{ request()->routeIs('about.*') ? 'active' : '' }}">
<a href="{{ route('about.index') }}"><span class="sub-item">{{ __('sidebar.about_us') }}</span></a>
</li>
@endcan
@can('view_services')
<li class="nav-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
<a href="{{ route('services.index') }}"><span class="sub-item">{{ __('sidebar.services') }}</span></a>
</li>
@endcan
@can('view_mission_titles')
<li class="nav-item {{ request()->routeIs('ourmissionTitel.*') ? 'active' : '' }}">
<a href="{{ route('ourmissionTitel.index') }}"><span class="sub-item">{{ __('sidebar.our_mission_titles') }}</span></a>
</li>
@endcan
@can('view_missions')
<li class="nav-item {{ request()->routeIs('ourmission.*') ? 'active' : '' }}">
<a href="{{ route('ourmission.index') }}"><span class="sub-item">{{ __('sidebar.our_mission') }}</span></a>
</li>
@endcan
@can('view_vision_titles')
<li class="nav-item {{ request()->routeIs('ourvisionTitel.*') ? 'active' : '' }}">
<a href="{{ route('ourvisionTitel.index') }}"><span class="sub-item">{{ __('sidebar.our_vision_titles') }}</span></a>
</li>
@endcan
@can('view_visions')
<li class="nav-item {{ request()->routeIs('ourvision.*') ? 'active' : '' }}">
<a href="{{ route('ourvision.index') }}"><span class="sub-item">{{ __('sidebar.our_vision') }}</span></a>
</li>
@endcan
@can('view_team')
<li class="nav-item {{ request()->routeIs('team.*') ? 'active' : '' }}">
<a href="{{ route('team.index') }}"><span class="sub-item">{{ __('sidebar.team') }}</span></a>
</li>
@endcan
@can('view_program_stages')
<li class="nav-item {{ request()->routeIs('program-stages.*') ? 'active' : '' }}">
<a href="{{ route('program-stages.index') }}"><span class="sub-item">{{ __('sidebar.program_stages') }}</span></a>
</li>
@endcan
@can('view_blogs')
<li class="nav-item {{ request()->routeIs('blogs.*') ? 'active' : '' }}">
<a href="{{ route('blogs.index') }}"><span class="sub-item">{{ __('sidebar.blogs') }}</span></a>
</li>
@endcan
@can('view_banners')
<li class="nav-item {{ request()->routeIs('banners.*') ? 'active' : '' }}">
<a href="{{ route('banners.index') }}"><span class="sub-item">{{ __('sidebar.banners') }}</span></a>
</li>
@endcan
</ul>
</div>
</li>
@endif
@endif

{{-- ==================== SALES MANAGER BLOCK ==================== --}}
@if(
auth('admin')->user()->can('view_leads') ||
auth('admin')->user()->can('view_AssignedLeads') ||
auth('admin')->user()->can('view_unassignedleads') ||
auth('admin')->user()->can('view_lead_sources') ||
auth('admin')->user()->can('view_SalseAgent') ||
auth('admin')->user()->can('view_sales_performance') ||
auth('admin')->user()->can('access_coaching') ||
auth('admin')->user()->can('view_calls') ||
auth('admin')->user()->can('access_call_scripts') ||
auth('admin')->user()->can('view_call_quality') ||
auth('admin')->user()->can('view_pending_reviews') ||
auth('admin')->user()->can('view_escalated_leads') ||
auth('admin')->user()->can('view_daily_reports') ||
auth('admin')->user()->can('view_weekly_reports') ||
auth('admin')->user()->can('view_lead_quality') ||
auth('admin')->user()->can('view_conversion_funnel')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.sales_manager') }}</h4>
</li>
@can('view_leads')
<li class="nav-item {{ request()->routeIs('sales.manager.leads.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.leads.index') }}">
<i class="fas fa-user-plus"></i>
<p>{{ __('sidebar.all_leads') }}</p>
</a>
</li>
@endcan
@can('manage_call_scripts')
<li class="nav-item {{ request()->routeIs('call-scripts.index') ? 'active' : '' }}">
<a href="{{ route('sales.manager.call-scripts.index') }}">
<i class="fas fa-file-alt"></i>
<p>{{ __('sidebar.manage_call_scripts') }}</p>
</a>
</li>
@endcan
@can('view_AssignedLeads')
<li class="nav-item {{ request()->routeIs('sales.manager.AssignedLeads.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.AssignedLeads.index') }}">
<i class="fas fa-user-check"></i>
<p>{{ __('sidebar.assigned_leads') }}</p>
</a>
</li>
@endcan
@can('view_unassignedleads')
<li class="nav-item {{ request()->routeIs('sales.manager.unassignedleads.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.unassignedleads.index') }}">
<i class="fas fa-user-slash"></i>
<p>{{ __('sidebar.unassigned_leads') }}</p>
</a>
</li>
@endcan
@can('view_lead_sources')
<li class="nav-item {{ request()->routeIs('sales.manager.lead-sources.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.lead-sources.index') }}">
<i class="fas fa-chart-pie"></i>
<p>{{ __('sidebar.lead_sources') }}</p>
</a>
</li>
@endcan
@can('view_salseagent')
<li class="nav-item {{ request()->routeIs('sales.manager.Team.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.Team.index') }}">
<i class="fas fa-users-cog"></i>
<p>{{ __('sidebar.my_team') }}</p>
</a>
</li>
@endcan
@can('handoff_to_hr')
<li class="nav-item {{ request()->routeIs('sales.manager.confirmed-leads.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.confirmed-leads.index') }}">
<i class="fas fa-users-cog"></i>
<p>{{ __('sidebar.confirmed_leads') }}</p>
</a>
</li>
@endcan
@can('view_calls')
<li class="nav-item {{ request()->routeIs('sales.manager.call-reviews.index') ? 'active' : '' }}">
<a href="{{ route('sales.manager.call-reviews.index') }}">
<i class="fas fa-history"></i>
<p>{{ __('sidebar.call_review') }}</p>
</a>
</li>
@endcan
@can('view_call_quality')
<li class="nav-item {{ request()->routeIs('sales.manager.call-quality') ? 'active' : '' }}">
<a href="{{ route('sales.manager.call-reviews.reports') }}">
<i class="fas fa-signal"></i>
<p>{{ __('sidebar.call_quality') }}</p>
</a>
</li>
@endcan
@can('view_SalseAgent')
<li class="nav-item ">
<a href="{{ route('sales.manager.Team.index') }}">
<i class="fas fa-users"></i>
<p>{{ __('sidebar.team_performance') }}</p>
</a>
</li>
@endcan
@can('view_daily_reports')
<li class="nav-item {{ request()->routeIs('sales.manager.performance.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.performance.dashboard') }}">
<i class="fas fa-chart-line"></i>
<p>{{ __('sidebar.daily_report') }}</p>
</a>
</li>
@endcan
@can('view_weekly_reports')
<li class="nav-item {{ request()->routeIs('sales.manager.performance.weekly.*') ? 'active' : '' }}">
<a href="{{ route('sales.manager.performance.weeklyDashboard') }}">
<i class="fas fa-calendar-week"></i>
<p>{{ __('sidebar.weekly_report') }}</p>
</a>
</li>
@endcan
@endif

{{-- ==================== SALES AGENT BLOCK ==================== --}}
@if(
auth('admin')->user()->can('view_my_leads') ||
auth('admin')->user()->can('make_new_calls') ||
auth('admin')->user()->can('view_call_history') ||
auth('admin')->user()->can('access_screening_forms') ||
auth('admin')->user()->can('handoff_to_hr') ||
auth('admin')->user()->can('access_training_resources') ||
auth('admin')->user()->can('view_performance_dashboard') ||
auth('admin')->user()->can('view_assigned_leads')
)
<li class="nav-section">
<span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
<h4 class="text-section">{{ __('sidebar.sales_agent') }}</h4>
</li>
@can('view_my_leads')
<li class="nav-item {{ request()->routeIs('sales.agent.my-leads.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.my-leads.index') }}">
<i class="fas fa-users"></i>
<p>{{ __('sidebar.my_leads') }}</p>
</a>
</li>
@endcan
@can('make_new_calls')
<li class="nav-item {{ request()->routeIs('sales.agent.call-records.new-call.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.call-records.new-call.index') }}">
<i class="fas fa-phone-alt"></i>
<p>{{ __('sidebar.new_call') }}</p>
</a>
</li>
@endcan
@can('view_call_history')
<li class="nav-item {{ request()->routeIs('sales.agent.call-history.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.call-history.index') }}">
<i class="fas fa-history"></i>
<p>{{ __('sidebar.call_history') }}</p>
</a>
</li>
@endcan
@can('access_screening_forms')
<li class="nav-item {{ request()->routeIs('sales.agent.screening-forms.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.screening-forms.index') }}">
<i class="fas fa-clipboard-check"></i>
<p>{{ __('sidebar.screening_forms') }}</p>
</a>
</li>
@endcan
@can('access_training_resources')
<li class="nav-item {{ request()->routeIs('sales.agent.training-resources.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.training-resources.index') }}">
<i class="fas fa-graduation-cap"></i>
<p>{{ __('sidebar.training_resources') }}</p>
</a>
</li>
@endcan
@can('view_performance_dashboard')
<li class="nav-item {{ request()->routeIs('sales.agent.performance-dashboard.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.performance-dashboard.index') }}">
<i class="fas fa-chart-line"></i>
<p>{{ __('sidebar.performance_dashboard') }}</p>
</a>
</li>
@endcan
@can('view_assigned_leads')
<li class="nav-item {{ request()->routeIs('sales.agent.assigned-leads.*') ? 'active' : '' }}">
<a href="{{ route('sales.agent.assigned-leads.index') }}">
<i class="fas fa-tasks"></i>
<p>{{ __('sidebar.assigned_leads') }}</p>
</a>
</li>
@endcan
@endif
</ul>
</div>
</div>
</div>
<!-- End Unified Dynamic Sidebar with Localization -->
<div class="main-panel">
<div class="main-header">
<div class="main-header-logo">
<div class="logo-header" data-background-color="dark">
<a href="{{ route('HR.manager.dashboard') }}" class="logo">
<img src="{{ asset($settings->logo_light ?? 'dist/img/kaiadmin/logo_light.svg') }}"
alt="{{ __('sidebar.app_name') }}"
class="navbar-brand"
height="50" />
</a>
<div class="nav-toggle">
<button class="btn btn-toggle toggle-sidebar">
<i class="gg-menu-right"></i>
</button>
<button class="btn btn-toggle sidenav-toggler">
<i class="gg-menu-left"></i>
</button>
</div>
<button class="topbar-toggler more">
<i class="gg-more-vertical-alt"></i>
</button>
</div>
</div>
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
<div class="container-fluid">
<nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
<div class="input-group">
<div class="input-group-prepend">
<button type="submit" class="btn btn-search pe-1">
<i class="fa fa-search search-icon"></i>
</button>
</div>
<input type="text" placeholder="{{ __('sidebar.search_placeholder') }}" class="form-control" />
</div>
</nav>
<ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
<li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
<i class="fa fa-search"></i>
</a>
<ul class="dropdown-menu dropdown-search animated fadeIn">
<form class="navbar-left navbar-form nav-search">
<div class="input-group">
<input type="text" placeholder="{{ __('sidebar.search_placeholder') }}" class="form-control" />
</div>
</form>
</ul>
</li>
<!-- زر تغيير اللغة -->
<li class="nav-item topbar-icon dropdown hidden-caret">
<a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown">
@if(LaravelLocalization::getCurrentLocale() == 'ar')
<i class="fas fa-language"></i> <span class="d-none d-md-inline">العربية</span>
@else
<i class="fas fa-language"></i> <span class="d-none d-md-inline">English</span>
@endif
</a>
<ul class="dropdown-menu animated fadeIn" aria-labelledby="langDropdown">
<li>
<a class="dropdown-item" href="{{ LaravelLocalization::getLocalizedURL('ar') }}">
<span class="me-2">🇸🇦</span> العربية
</a>
</li>
<li>
<a class="dropdown-item" href="{{ LaravelLocalization::getLocalizedURL('en') }}">
<span class="me-2">🇺🇸</span> English
</a>
</li>
</ul>
</li>
<li class="nav-item topbar-icon dropdown hidden-caret">
<a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button">
<i class="fa fa-envelope"></i>
</a>
</li>
<li class="nav-item topbar-icon dropdown hidden-caret">
<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
<i class="fa fa-bell"></i>
@if($unreadNotifications > 0)
<span class="notification">{{ $unreadNotifications }}</span>
@endif
</a>
<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
<li>
<div class="dropdown-title">
{{ __('sidebar.notification_title', ['count' => $unreadNotifications]) }}
</div>
</li>
<li>
<div class="notif-scroll scrollbar-outer">
<div class="notif-center">
@if($currentUser && $currentUser->unreadNotifications)
@forelse($currentUser->unreadNotifications as $notification)
@php $data = $notification->data; @endphp
<a href="{{ $data['url'] ?? '#' }}" class="mark-as-read" data-id="{{ $notification->id }}">
<div class="notif-icon notif-primary">
<i class="fa fa-user-plus"></i>
</div>
<div class="notif-content">
<span class="block">{{ $data['message'] ?? __('sidebar.new_notification') }}</span>
<span class="time">{{ $notification->created_at->diffForHumans() }}</span>
</div>
</a>
@empty
<p>{{ __('sidebar.no_notifications') }}</p>
@endforelse
@endif
</div>
</div>
</li>
<li>
<a class="see-all" href="{{ route('admin.notifications.index') }}">
{{ __('sidebar.see_all_notifications') }} <i class="fa fa-angle-right"></i>
</a>
</li>
</ul>
</li>
<li class="nav-item topbar-icon dropdown hidden-caret">
<a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
<i class="fas fa-layer-group"></i>
</a>
<div class="dropdown-menu quick-actions animated fadeIn">
<div class="quick-actions-header">
<span class="title mb-1">{{ __('sidebar.quick_actions') }}</span>
<span class="subtitle op-7">{{ __('sidebar.shortcuts') }}</span>
</div>
<div class="quick-actions-scroll scrollbar-outer">
<div class="quick-actions-items">
<div class="row m-0">
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-danger rounded-circle">
<i class="far fa-calendar-alt"></i>
</div>
<span class="text">{{ __('sidebar.calendar') }}</span>
</div>
</a>
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-warning rounded-circle">
<i class="fas fa-map"></i>
</div>
<span class="text">{{ __('sidebar.maps') }}</span>
</div>
</a>
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-info rounded-circle">
<i class="fas fa-file-excel"></i>
</div>
<span class="text">{{ __('sidebar.reports') }}</span>
</div>
</a>
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-success rounded-circle">
<i class="fas fa-envelope"></i>
</div>
<span class="text">{{ __('sidebar.emails') }}</span>
</div>
</a>
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-primary rounded-circle">
<i class="fas fa-file-invoice-dollar"></i>
</div>
<span class="text">{{ __('sidebar.invoice') }}</span>
</div>
</a>
<a class="col-6 col-md-4 p-0" href="#">
<div class="quick-actions-item">
<div class="avatar-item bg-secondary rounded-circle">
<i class="fas fa-credit-card"></i>
</div>
<span class="text">{{ __('sidebar.payments') }}</span>
</div>
</a>
</div>
</div>
</div>
</div>
</li>
{{-- ✅ زر تتبع العمل عن بُعد (للمدراء فقط) --}}
@php
    $currentAdmin = auth()->guard('admin')->user();
    $isWorkingRemotely = $currentAdmin?->work_mode === 'remote' && $currentAdmin?->activeWorkSession;
@endphp

@if($currentAdmin && ($currentAdmin->hasPermission('view_attendance_logs') || $currentAdmin->is_super_admin))
<li class="nav-item topbar-icon dropdown hidden-caret">
    <a class="nav-link dropdown-toggle" href="#" id="remoteWorkDropdown" role="button" data-bs-toggle="dropdown">
        <i class="fas fa-laptop-house {{ $isWorkingRemotely ? 'text-success' : 'text-secondary' }}"></i>
        @if($isWorkingRemotely)
            <span class="badge badge-success badge-sm">نشط</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-user animated fadeIn" aria-labelledby="remoteWorkDropdown">
        <li>
            <div class="dropdown-header">
                <i class="fas fa-laptop-house me-2"></i> {{ __('sidebar.remote_work') }}
            </div>
        </li>
        <li>
            <div class="dropdown-divider"></div>
        </li>
        
        {{-- حالة العمل الحالية --}}
        <li>
            <div class="px-3 py-2">
                <small class="text-muted d-block">{{ __('sidebar.current_status') }}</small>
                <span id="workStatusBadge" class="badge {{ $isWorkingRemotely ? 'bg-success' : 'bg-secondary' }} mt-1">
                    {{ $isWorkingRemotely ? __('sidebar.working_remotely') : __('sidebar.offline') }}
                </span>
            </div>
        </li>
        
        {{-- أزرار التحكم --}}
        <li>
            <div class="dropdown-divider"></div>
        </li>
        <li id="startRemoteWorkBtn" style="{{ $isWorkingRemotely ? 'display:none;' : '' }}">
            <a class="dropdown-item" href="#" onclick="startRemoteWork(); return false;">
                <i class="fas fa-play-circle text-success me-2"></i> {{ __('sidebar.start_remote_work') }}
            </a>
        </li>
        <li id="endRemoteWorkBtn" style="{{ !$isWorkingRemotely ? 'display:none;' : '' }}">
            <a class="dropdown-item" href="#" onclick="endRemoteWork(); return false;">
                <i class="fas fa-stop-circle text-danger me-2"></i> {{ __('sidebar.end_remote_work') }}
            </a>
        </li>
        
        {{-- مدة الجلسة الحالية --}}
        <li id="sessionDuration" class="{{ !$isWorkingRemotely ? 'd-none' : '' }}">
            <div class="dropdown-divider"></div>
            <div class="px-3 py-2">
                <small class="text-muted">{{ __('sidebar.session_duration') }}</small>
                <p class="mb-0 fw-bold" id="currentSessionTime">--:--</p>
            </div>
        </li>
    </ul>
</li>
@endif
<li class="nav-item topbar-user dropdown hidden-caret">
<a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
<div class="avatar-sm">
<!-- ✅ متسق ونظيف -->
<img src="{{ $currentUser?->avatar_url }}" alt="..." class="avatar-img rounded-circle" />
</div>
<span class="profile-username">
<span class="op-7">{{ __('sidebar.hi') }}</span>
<span class="fw-bold">{{ $currentUser?->name ?? 'Guest' }}</span>
</span>
</a>
<ul class="dropdown-menu dropdown-user animated fadeIn">
<div class="dropdown-user-scroll scrollbar-outer">
<li>
<div class="user-box">
<div class="avatar-lg"><!-- ✅ متسق ونظيف -->
<img src="{{ $currentUser?->avatar_url }}"
alt="image profile"
class="avatar-img rounded" />
</div>
<div class="u-text">
<h4>{{ $currentUser?->name ?? 'Guest' }}</h4>
<p class="text-muted" style="font-size:8px">{{ $currentUser?->email ?? 'N/A' }}</p>
<a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}"
class="btn btn-xs btn-secondary btn-sm">
{{ __('sidebar.view_profile_btn') }}
</a>
</div>
</div>
</li>
<li>
<div class="dropdown-divider"></div>
<a class="dropdown-item" href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('sidebar.my_profile') }}</a>
<a class="dropdown-item" href="#">{{ __('sidebar.my_balance') }}</a>
<a class="dropdown-item" href="#">{{ __('sidebar.inbox') }}</a>
<div class="dropdown-divider"></div>
<a class="dropdown-item" href="#">{{ __('sidebar.account_settings') }}</a>
<div class="dropdown-divider"></div>
<a class="dropdown-item" href="#">
<form action="{{ route('logout') }}" method="POST" style="display:inline;">
@csrf
<button type="submit" class="btn btn-default btn-flat float-end">
{{ __('sidebar.logout') }}
</button>
</form>
</a>
</li>
</div>
</ul>
</li>
</ul>
</div>
</nav>
</div>
<div class="container">
<div class="page-inner">
<!-- Breadcrumbs -->
<div class="page-header">
<ul class="breadcrumbs">
@yield('breadcrumbs')
</ul>
</div>
<!-- Main Content -->
@yield('content')
</div>
</div>
</div>
</div>
<!-- Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios@1.6.7/dist/axios.min.js"></script>
<!-- Core JS Files -->
<script src="{{ asset('dist/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('dist/js/core/popper.min.js') }}"></script>
<script src="{{ asset('dist/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('dist/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('dist/js/kaiadmin.min.js') }}"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- Sweet Alert -->
<script src="{{ asset('dist/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
<!-- Custom Scripts -->
@yield('scripts')
@stack('scripts')
<!-- OrgChart JS -->
@stack('orgchart')
<!-- Notification Mark as Read -->
<script>
$(document).ready(function() {
$('.mark-as-read').on('click', function(e) {
e.preventDefault();
const notificationId = $(this).data('id');
const redirectUrl = $(this).attr('href');
const csrfToken = $('meta[name="csrf-token"]').attr('content');
// المسار الكامل مع الـ locale
const locale = document.documentElement.lang;
const url = `/${locale}/admin/notifications/${notificationId}/mark-as-read`;
$.ajax({
url: url,
method: 'POST',
headers: {
'X-CSRF-TOKEN': csrfToken
},
success: function() {
window.location.href = redirectUrl;
},
error: function() {
// إذا فشل AJAX، اذهب للرابط مباشرةً
window.location.href = redirectUrl;
}
});
});
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // متغيرات الحالة
        let isWorkingRemotely = {{ $isWorkingRemotely ? 'true' : 'false' }};
        let sessionStartTime = null;
        let sessionTimer = null;
        
        // ✅ دالة بدء العمل عن بُعد
        async function startRemoteWork() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const notes = prompt('{{ __("sidebar.remote_work_notes_prompt") }}', '');
            
            if (notes === null) return; // إلغاء من المستخدم
            
            try {
                const response = await fetch('/HRdashboard/remote-work/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ notes: notes })
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    // تحديث الواجهة
                    isWorkingRemotely = true;
                    sessionStartTime = new Date(data.session.login_time);
                    
                    updateWorkStatusUI(true);
                    startSessionTimer();
                    
                    // إشعار نجاح
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __("sidebar.remote_work_started") }}',
                            text: data.success,
                            timer: 3000,
                            showConfirmButton: false
                        });
                    } else {
                        alert(data.success);
                    }
                    
                    // تسجيل في الكونسول للتشخيص
                    console.log('Remote work started:', data.session);
                } else {
                    throw new Error(data.error || '{{ __("sidebar.remote_work_start_failed") }}');
                }
            } catch (error) {
                console.error('Error starting remote work:', error);
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __("sidebar.error") }}',
                        text: error.message,
                        confirmButtonText: '{{ __("sidebar.ok") }}'
                    });
                } else {
                    alert(error.message);
                }
            }
        }
        
        // ✅ دالة إنهاء العمل عن بُعد
        async function endRemoteWork() {
            if (!confirm('{{ __("sidebar.confirm_end_remote_work") }}')) {
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            try {
                const response = await fetch('/HRdashboard/remote-work/end', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    // تحديث الواجهة
                    isWorkingRemotely = false;
                    sessionStartTime = null;
                    
                    if (sessionTimer) {
                        clearInterval(sessionTimer);
                        sessionTimer = null;
                    }
                    
                    updateWorkStatusUI(false);
                    
                    // إشعار نجاح مع المدة
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __("sidebar.remote_work_ended") }}',
                            text: `${data.success}\n${__('sidebar.session_duration')}: ${data.duration}`,
                            timer: 4000,
                            showConfirmButton: false
                        });
                    } else {
                        alert(`${data.success}\n${__('sidebar.session_duration')}: ${data.duration}`);
                    }
                    
                    console.log('Remote work ended:', data);
                } else {
                    throw new Error(data.error || '{{ __("sidebar.remote_work_end_failed") }}');
                }
            } catch (error) {
                console.error('Error ending remote work:', error);
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __("sidebar.error") }}',
                        text: error.message,
                        confirmButtonText: '{{ __("sidebar.ok") }}'
                    });
                } else {
                    alert(error.message);
                }
            }
        }
        
        // ✅ تحديث واجهة حالة العمل
        function updateWorkStatusUI(isActive) {
            const statusBadge = document.getElementById('workStatusBadge');
            const startBtn = document.getElementById('startRemoteWorkBtn');
            const endBtn = document.getElementById('endRemoteWorkBtn');
            const sessionDuration = document.getElementById('sessionDuration');
            const icon = document.querySelector('#remoteWorkDropdown i');
            
            if (isActive) {
                // حالة: يعمل عن بُعد
                if (statusBadge) {
                    statusBadge.className = 'badge bg-success mt-1';
                    statusBadge.textContent = '{{ __("sidebar.working_remotely") }}';
                }
                if (startBtn) startBtn.style.display = 'none';
                if (endBtn) endBtn.style.display = 'block';
                if (sessionDuration) sessionDuration.classList.remove('d-none');
                if (icon) {
                    icon.className = 'fas fa-laptop-house text-success';
                    icon.parentElement.querySelector('.badge')?.classList.remove('d-none');
                }
            } else {
                // حالة: غير متصل
                if (statusBadge) {
                    statusBadge.className = 'badge bg-secondary mt-1';
                    statusBadge.textContent = '{{ __("sidebar.offline") }}';
                }
                if (startBtn) startBtn.style.display = 'block';
                if (endBtn) endBtn.style.display = 'none';
                if (sessionDuration) sessionDuration.classList.add('d-none');
                if (icon) {
                    icon.className = 'fas fa-laptop-house text-secondary';
                    icon.parentElement.querySelector('.badge')?.classList.add('d-none');
                }
            }
        }
        
        // ✅ بدء عداد مدة الجلسة
        function startSessionTimer() {
            if (sessionTimer) clearInterval(sessionTimer);
            
            const timeDisplay = document.getElementById('currentSessionTime');
            if (!timeDisplay || !sessionStartTime) return;
            
            sessionTimer = setInterval(() => {
                const now = new Date();
                const diffMs = now - sessionStartTime;
                const diffMins = Math.floor(diffMs / 60000);
                const hours = Math.floor(diffMins / 60);
                const mins = diffMins % 60;
                
                timeDisplay.textContent = 
                    hours > 0 ? `${hours}س ${mins}د` : `${mins}د`;
            }, 60000); // تحديث كل دقيقة
            
            // تحديث فوري
            const now = new Date();
            const diffMs = now - sessionStartTime;
            const diffMins = Math.floor(diffMs / 60000);
            const hours = Math.floor(diffMins / 60);
            const mins = diffMins % 60;
            timeDisplay.textContent = hours > 0 ? `${hours}س ${mins}د` : `${mins}د`;
        }
        
        // ✅ جعل الدوال متاحة عالمياً
        window.startRemoteWork = startRemoteWork;
        window.endRemoteWork = endRemoteWork;
        
        // ✅ بدء العداد إذا كان المستخدم يعمل عن بُعد بالفعل عند تحميل الصفحة
        @if($isWorkingRemotely && $currentAdmin?->activeWorkSession)
            sessionStartTime = new Date('{{ $currentAdmin->activeWorkSession->login_time ?? now() }}');
            startSessionTimer();
        @endif
    });
</script> 
</body>
</html>
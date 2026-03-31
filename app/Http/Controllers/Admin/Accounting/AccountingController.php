<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountingController extends Controller
{
    /**
     * Display the Accounting Manager dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        return view('admin.Adminsprofiles.AccountingAdminprofile');
    }

    /**
     * Display the financial escalations inbox.
     *
     * @return \Illuminate\View\View
     */
    public function escalations()
    {
        // Later: pass $pendingEscalations = Escalation::pending()->count();
        return view('Admin.AdminControl.Accounting.escalations.index');
    }

    /**
     * Display scholarship requests.
     *
     * @return \Illuminate\View\View
     */
    public function scholarships()
    {
        return view('Admin.AdminControl.Accounting.scholarships.index');
    }

    /**
     * Display refund and cancellation requests.
     *
     * @return \Illuminate\View\View
     */
    public function refunds()
    {
        return view('Admin.AdminControl.Accounting.refunds.index');
    }

    /**
     * Display payment verification page.
     *
     * @return \Illuminate\View\View
     */
    public function payments()
    {
        return view('Admin.AdminControl.Accounting.payments.index');
    }

    /**
     * Display installment management page.
     *
     * @return \Illuminate\View\View
     */
    public function installments()
    {
        return view('Admin.AdminControl.Accounting.installments.index');
    }

    /**
     * Display individual student payments (detailed view).
     *
     * @return \Illuminate\View\View
     */
    public function studentPayments()
    {
        return view('Admin.AdminControl.Accounting.payments.student');
    }

    /**
     * Display financial reports.
     *
     * @return \Illuminate\View\View
     */
    public function reports()
    {
        return view('Admin.AdminControl.Accounting.reports.index');
    }

    /**
     * Display revenue dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function revenue()
    {
        return view('Admin.AdminControl.Accounting.reports.revenue');
    }

    /**
     * Display audit log (financial actions history).
     *
     * @return \Illuminate\View\View
     */
    public function audit()
    {
        return view('Admin.AdminControl.Accounting.reports.audit');
    }

    /**
     * Display Accounting settings (payment policies, fees, etc.).
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('Admin.AdminControl.Accounting.settings.index');
    }
    /**
     * Display payroll management page.
     *
     * @return \Illuminate\View\View
     */
    public function payroll()
    {
        return view('Admin.AdminControl.Accounting.payroll.index');
    }
    /**
     * Display employees management page.
     *
     * @return \Illuminate\View\View
     */
    public function employees()
    {
        return view('Admin.AdminControl.Accounting.payroll.employees');
    }
    /**
     * Display invoice management page.
     *
     * @return \Illuminate\View\View
     */
    public function invoice()
    {
        return view('Admin.AdminControl.Accounting.payroll.invoice');
    }

    /**
     * Display monthly report.
     *
     * @return \Illuminate\View\View
     */
    public function monthly()
    {
        return view('Admin.AdminControl.Accounting.payroll.monthly');
    } 

    public function payrollreports()
    {
        return view('Admin.AdminControl.Accounting.payroll.reports');
    }
    public function loans()
    {
        return view('Admin.AdminControl.Accounting.payroll.loans');
    } 
    public function commissions()
    {
        return view('Admin.AdminControl.Accounting.payroll.commissions');
    } 

}
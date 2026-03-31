<?php

namespace App\Http\Controllers\Admin\CustomerServices;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerServicesController extends Controller
{
    /**
     * عرض الملف المالي للطالب
     */
    public function CustomerFinancialProfile()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'email' => 'ahmed.samy@example.com',
            'phone' => '+201001234567',
            'program' => 'بايثون — المستوى المتقدم',
            'status' => 'active',
            'status_label' => 'مؤهل',
            'total' => 8000,
            'paid' => 3200,
            'due' => 4800,
            'paid_ratio' => 40,
            'installments_count' => 3,
            'has_overdue' => true,
            'avatar' => '/dist/img/1.jpg',
            'installments' => [
                ['amount' => 3200, 'status' => 'paid', 'due_date' => '1 ديسمبر 2025', 'paid_date' => '1 يناير 2026', 'receipt' => '/dist/img/receipt1.jpg'],
                ['amount' => 2400, 'status' => 'overdue', 'due_date' => '28 ديسمبر 2025', 'days' => 3, 'paid_date' => null, 'receipt' => null],
                ['amount' => 2400, 'status' => 'pending', 'due_date' => '27 يناير 2026', 'paid_date' => null, 'receipt' => null],
            ]
        ];

        return view('admin.AdminControl.customer-services.CustomerFinancialProfile', compact('student'));
    }

    /**
     * عرض صفحة تتبع الطلبات
     */
    public function RequestStatusTracker()
    {
        // ✅ أضفت $student افتراضي علشان متحصلش أخطاء لو استخدمتها الصفحة
        $student = (object) [
            'id' => 0,
            'name' => '—',
            'program' => '—',
        ];

        return view('admin.AdminControl.customer-services.RequestStatusTracker', compact('student'));
    }

    /**
     * عرض صفحة سياسات الدفع
     */
    public function ViewPaymentPolicies()
    {
        $student = (object) [
            'id' => 0,
            'name' => '—',
            'program' => '—',
        ];

        return view('admin.AdminControl.customer-services.ViewPaymentPolicies', compact('student'));
    }

    /**
     * إرسال تذكير دفع
     */
    public function SendPaymentReminder()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'email' => 'ahmed.samy@example.com',
            'phone' => '+201001234567',
            'program' => 'بايثون — المستوى المتقدم',
        ];

        return view('admin.AdminControl.customer-services.SendPaymentReminder', compact('student'));
    }

    /**
     * إرسال طلب تصعيد مالي
     */
    public function SubmitFinancialEscalation()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'program' => 'بايثون',
            'has_overdue' => true,
            
            'email' => 'ahmed.samy@example.com',
            'phone' => '+201001234567',

        ];

        return view('admin.AdminControl.customer-services.SubmitFinancialEscalation', compact('student'));
    }

    /**
     * طلب منحة أولي
     */
    public function RequestScholarshipPreliminary()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'program' => 'بايثون — المستوى المتقدم',
        ];

        return view('admin.AdminControl.customer-services.RequestScholarship-Preliminary', compact('student'));
    }

    /**
     * إعادة إصدار سند استلام
     */
    public function RequestReceiptReissue()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'email' => 'ahmed.samy@example.com',
            'phone' => '+201001234567',
            'program' => 'بايثون — المستوى المتقدم', // ✅ أضفت program هنا
        ];

        return view('admin.AdminControl.customer-services.RequestReceiptReissue', compact('student'));
    }
    /**
     * إضافة طالب جديد
     */
    public function AddNewStudent()
    {
        return view('admin.AdminControl.customer-services.add-new-student');
    }

    /**
     * شكاوى العملاء
     */
    public function complaints()
    {
        return view('admin.AdminControl.customer-services.complaints');
    }

    /**
     * استبيان رضا العملاء
     */
    public function SatisfactionSurvey()
    {
        return view('admin.AdminControl.customer-services.satisfaction-survey');
    }

    /**
     * عرض العقد الإلكتروني
     */
    public function ViewEContract()
    {
        $student = (object) [
            'id' => 187,
            'code' => '#STU-2026-0187',
            'name' => 'أحمد سمير',
            'program' => 'بايثون — المستوى المتقدم',
        ];

        return view('admin.AdminControl.customer-services.view-e-contract', compact('student'));
    }
    /**
     * أداء الوكيل
     */
    public function AgentPerformance()
    {
        return view('admin.AdminControl.customer-services.agent-performance');
    }
    /**
     * قاعدة المعرفة
     */
    public function KnowledgeBase()
    {
        return view('admin.AdminControl.customer-services.knowledge-base');
    }
}
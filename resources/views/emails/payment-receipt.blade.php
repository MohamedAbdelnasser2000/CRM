<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $receipt['receipt_number'] }} - إيصال دفع</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Tajawal', 'Segoe UI', Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            direction: rtl;
        }
        .email-wrapper {
            max-width: 650px;
            margin: 20px auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 30px;
            text-align: center;
        }
        .email-header .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .email-header .receipt-title {
            font-size: 20px;
            opacity: 0.95;
        }
        .receipt-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            margin-top: 10px;
            font-size: 14px;
        }
        .email-body {
            padding: 30px;
        }
        .receipt-card {
            background: #f8f9fa;
            border: 2px dashed #667eea;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .receipt-row:last-child {
            border-bottom: none;
        }
        .receipt-row .label {
            color: #666;
            font-weight: 500;
        }
        .receipt-row .value {
            font-weight: bold;
            color: #333;
        }
        .amount-highlight {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        .amount-highlight .amount {
            font-size: 28px;
            font-weight: bold;
        }
        .amount-highlight .label {
            font-size: 14px;
            opacity: 0.9;
        }
        .student-info {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #e0e0e0;
        }
        .student-info h4 {
            color: #667eea;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .footer {
            background: #f8f9fa;
            padding: 25px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
        }
        .footer .company-name {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        .footer .contact-info {
            margin: 10px 0;
        }
        .footer .contact-info a {
            color: #667eea;
            text-decoration: none;
            margin: 0 8px;
        }
        .qr-section {
            text-align: center;
            margin: 25px 0;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
        }
        .qr-section .qr-placeholder {
            width: 120px;
            height: 120px;
            background: #f0f0f0;
            border: 2px solid #667eea;
            border-radius: 10px;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-size: 12px;
        }
        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        @media (max-width: 600px) {
            .email-wrapper {
                margin: 10px;
                border-radius: 12px;
            }
            .email-header, .email-body, .footer {
                padding: 20px;
            }
            .receipt-row {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        {{-- Header --}}
        <div class="email-header">
            <div class="logo">{{ $receipt['company_name'] }}</div>
            <div class="receipt-title">🧾 إيصال دفع إلكتروني</div>
            <div class="receipt-badge">
                رقم الإيصال: {{ $receipt['receipt_number'] }}
            </div>
        </div>

        {{-- Body --}}
        <div class="email-body">
            <p>أهلاً بك <strong>{{ $receipt['student_name'] }}</strong>،</p>
            
            <div class="success-message">
                ✅ <strong>تم استلام دفعتك بنجاح!</strong><br>
                نشكرك على ثقتك في {{ $receipt['company_name'] }}
            </div>

            {{-- تفاصيل الدفع --}}
            <div class="receipt-card">
                <div class="receipt-row">
                    <span class="label">💰 المبلغ المدفوع</span>
                    <span class="value">{{ number_format($receipt['amount'], 2) }} ج.م</span>
                </div>
                <div class="receipt-row">
                    <span class="label">📅 تاريخ الدفع</span>
                    <span class="value">{{ \Carbon\Carbon::parse($receipt['payment_date'])->format('Y-m-d H:i') }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">💳 طريقة الدفع</span>
                    <span class="value">{{ $receipt['payment_method'] }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">📚 الكورس</span>
                    <span class="value">{{ $receipt['course_name'] }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">🔢 رقم القسط</span>
                    <span class="value">{{ $receipt['installment_number'] }}</span>
                </div>
            </div>

            {{-- المبلغ المميز --}}
            <div class="amount-highlight">
                <div class="label">إجمالي المبلغ المدفوع</div>
                <div class="amount">{{ number_format($receipt['amount'], 2) }} ج.م</div>
            </div>

            {{-- معلومات الطالب --}}
            <div class="student-info">
                <h4>👤 معلومات الطالب</h4>
                <div class="receipt-row">
                    <span class="label">الاسم</span>
                    <span class="value">{{ $receipt['student_name'] }}</span>
                </div>
                @if($student->lead->phone)
                <div class="receipt-row">
                    <span class="label">الهاتف</span>
                    <span class="value">{{ $student->lead->phone }}</span>
                </div>
                @endif
                @if($student->lead->email)
                <div class="receipt-row">
                    <span class="label">البريد الإلكتروني</span>
                    <span class="value">{{ $student->lead->email }}</span>
                </div>
                @endif
            </div>

            {{-- QR Code (اختياري) --}}
            <div class="qr-section">
                <div class="qr-placeholder">
                    QR Code<br>(للتحقق)
                </div>
                <small style="color: #666;">امسح الكود للتحقق من صحة الإيصال</small>
            </div>

            <p style="margin-top: 25px; color: #666;">
                هذا إيصال دفع رسمي صادر من {{ $receipt['company_name'] }}.
                يُرجى الاحتفاظ به كإثبات للدفع.
            </p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="company-name">{{ $receipt['company_name'] }}</div>
            <div class="contact-info">
                📞 <a href="tel:{{ $receipt['company_phone'] }}">{{ $receipt['company_phone'] }}</a>
                ✉️ <a href="mailto:{{ $receipt['company_email'] }}">{{ $receipt['company_email'] }}</a>
            </div>
            <div style="margin-top: 15px; font-size: 12px; color: #999;">
                © {{ date('Y') }} {{ $receipt['company_name'] }}. جميع الحقوق محفوظة.
            </div>
        </div>
    </div>
</body>
</html>
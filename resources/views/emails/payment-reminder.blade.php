<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reminder->subject ?? 'تذكير دفع' }}</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            direction: rtl;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .email-body {
            padding: 30px;
            color: #333333;
            line-height: 1.6;
        }
        .student-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .student-info p {
            margin: 5px 0;
            color: #555555;
        }
        .message-content {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            white-space: pre-wrap;
        }
        .cta-button {
            display: inline-block;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #888888;
            font-size: 14px;
        }
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        {{-- Header --}}
        <div class="email-header">
            <h1>🔔 {{ $reminder->subject ?? 'تذكير دفع' }}</h1>
        </div>

        {{-- Body --}}
        <div class="email-body">
            <p>أهلاً بك <strong>{{ $studentName }}</strong>،</p>
            
            <p>نود تذكيرك بالمعلومات التالية:</p>

            {{-- معلومات الطالب --}}
            <div class="student-info">
                <p><strong>الاسم:</strong> {{ $studentName }}</p>
                @if(isset($reminder->meta_data['installment_amount']) && $reminder->meta_data['installment_amount'])
                    <p><strong>المبلغ المستحق:</strong> {{ number_format($reminder->meta_data['installment_amount'], 2) }} ج.م</p>
                @endif
                @if($reminder->recipient_contact)
                <p><strong>جهة الاتصال:</strong> {{ $reminder->recipient_contact }}</p>
                @endif
                <p><strong>تاريخ الإرسال:</strong> {{ now()->format('Y-m-d H:i') }}</p>
            </div>

            {{-- محتوى الرسالة --}}
            <div class="message-content">
                {!! nl2br(e($messageContent)) !!}
            </div>

            {{-- زر الدعوة للإجراء --}}
            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/student/dashboard" class="cta-button">
                    📍 الذهاب للوحة التحكم
                </a>
            </div>

            <p>إذا كان لديك أي استفسار، لا تتردد في التواصل معنا.</p>
        </div>

        {{-- Footer --}}
        <div class="email-footer">
            <p><strong>{{ $companyName }}</strong></p>
            <p>📞 {{ $supportPhone }} | ✉️ {{ $supportEmail }}</p>
            
            <div class="social-links">
                <a href="#">Facebook</a> |
                <a href="#">Twitter</a> |
                <a href="#">Instagram</a>
            </div>
            
            <p style="font-size: 12px; color: #aaaaaa;">
                هذه رسالة تلقائية، يرجى عدم الرد عليها مباشرة.
            </p>
        </div>
    </div>
</body>
</html>
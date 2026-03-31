{{-- resources/views/emails/lecture_notification.blade.php --}}
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إشعار محاضرة جديدة</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #007bff;">مرحباً {{ $studentName }},</h2>
        
        <p>تم إضافة محاضرة جديدة للكورس الخاص بك:</p>
        
        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;">
            <h3 style="margin: 0 0 10px 0;">{{ $lectureTitle }}</h3>
            <p><strong>الكورس:</strong> {{ $courseName }}</p>
            <p><strong>موعد المحاضرة:</strong> {{ $startTime }} - {{ $endTime }}</p>
        </div>
        
        @if($customMessage)
            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <p><strong>ملاحظة من المدرب:</strong></p>
                <p>{{ $customMessage }}</p>
            </div>
        @endif
        
        <p style="color: #6c757d; font-size: 14px;">
            يمكنك الدخول إلى لوحة التحكم لعرض تفاصيل المحاضرة.
        </p>
        
        <hr style="border: 1px solid #dee2e6; margin: 20px 0;">
        <p style="color: #6c757d; font-size: 12px;">
            هذه رسالة تلقائية، يرجى عدم الرد عليها.
        </p>
    </div>
</body>
</html>
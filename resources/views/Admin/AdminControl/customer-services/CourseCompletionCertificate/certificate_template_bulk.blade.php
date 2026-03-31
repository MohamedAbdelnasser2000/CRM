<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شهادات إتمام الدورة</title>
    <style>
        @page {
            margin: 0;
            size: A4 portrait;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            background: #ffffff;
            direction: rtl;
            font-size: 12px;
            line-height: 1.4;
            width: 200mm;
            height: 262mm;
        }
        
        .certificate-container {
            width: 100%;
            height: 100%;
            position: relative;
            padding: 3mm;
        }
        
        .certificate-border {
            width: 100%;
            height: 285.1mm;
            border: 5px solid #1a5f7a;
            padding: 1mm;
            position: relative;
        }
        
        .inner-border {
            border: 2px solid #c9a227;
            height: 99.5%;
            padding: 0mm;
            position: relative;
        }
        
        .corner-decoration {
            position: absolute;
            width: 35px;
            height: 35px;
            border: 2px solid #c9a227;
        }
        
        .corner-top-right { top: 4mm; right: 4mm; border-bottom: none; border-left: none; }
        .corner-top-left { top: 4mm; left: 4mm; border-bottom: none; border-right: none; }
        .corner-bottom-right { bottom: 4mm; right: 4mm; border-top: none; border-left: none; }
        .corner-bottom-left { bottom: 4mm; left: 4mm; border-top: none; border-right: none; }
        
        .header {
            text-align: center;
            margin-bottom: 3mm;
        }
        
        .logo {
            max-width: 60px;
            max-height: 60px;
            margin: 0 auto 8px;
        }
        
        .certificate-title {
            font-size: 24px;
            font-weight: bold;
            color: #1a5f7a;
            margin: 8px 0;
        }
        
        .certificate-subtitle {
            font-size: 11px;
            color: #666;
            margin: 0px 0;
        }
        
        .certificate-number {
            position: absolute;
            top: 8mm;
            left: 8mm;
            font-size: 9px;
            color: #999;
        }
        
        .main-content {
            text-align: center;
            margin: 10mm 0;
        }
        
        .present-text {
            font-size: 13px;
            color: #555;
            margin-bottom: 8px;
        }
        
        .recipient-name {
            font-size: 28px;
            font-weight: bold;
            color: #c9a227;
            padding: 10px 30px;
            display: inline-block;
            margin: 10px 0;
        }
        
        .completion-text {
            font-size: 12px;
            color: #555;
            margin: 12px 0;
        }
        
        .course-name {
            font-size: 18px;
            font-weight: bold;
            color: #1a5f7a;
            padding: 8px 20px;
            display: inline-block;
            margin: 10px 0;
        }
        .course-date {
            font-size: 18px;
            font-weight: bold;
            color: #124e65;
            padding: 2px 2px;
            display: inline-block;
            margin: 10px 0;
        }
        
        .course-details {
            margin: 15px 0;
            padding: 12px;
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .details-table td {
            padding: 6px 10px;
            text-align: center;
            border-left: 1px solid #e0e0e0;
            width: 25%;
        }
        
        .details-table td:first-child {
            border-right: 1px solid #e0e0e0;
        }
        
        .detail-label {
            font-size: 9px;
            color: #666;
            margin-bottom: 4px;
            font-weight: bold;
        }
        
        .detail-value {
            font-size: 11px;
            font-weight: bold;
            color: #1a5f7a;
        }
        
        .seal {
            position: absolute;
            bottom: 75mm;
            left: 50%;
            margin-left: -35px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            text-align: center;
            line-height: 70px;
        }
        
        .seal-text {
            font-size: 10px;
            font-weight: bold;
        }
        
        .signatures {
            display: table;
            width: 100%;
            margin-top: 20mm;
        }
        
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 12px 20px;
        }
        
        .signature-line {
            width: 140px;
            height: 1px;
            background: #1a5f7a;
            margin: 8px auto;
        }
        
        .signature-name {
            font-size: 11px;
            font-weight: bold;
            color: #1a5f7a;
            margin-top: 6px;
        }
        
        .signature-title {
            font-size: 9px;
            color: #666;
            margin-top: 2px;
        }
        
        .footer {
            position: absolute;
            bottom: 4mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #999;
        }
    </style>
</head>
<body>
    @foreach($students_data as $index => $student)
    <div class="certificate-container">
        <div class="certificate-border">
            <div class="inner-border">
                <div class="corner-decoration corner-top-right"></div>
                <div class="corner-decoration corner-top-left"></div>
                <div class="corner-decoration corner-bottom-right"></div>
                <div class="corner-decoration corner-bottom-left"></div>
                                
                <!-- Certificate Number -->
                
                <!-- في الـ Header -->
                <div class="header">
                    @if($student['company_logo'] && file_exists($student['company_logo']))
                        <img src="{{ $student['company_logo'] }}" style="max-width: 250px; width: 100% !important; margin-top: 20px;" alt="الشعار" class="logo">
                    @else
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background: #1a5f7a; border-radius: 50%; text-align: center; line-height: 80px; color: #fff; font-size: 32px; font-weight: bold;">
                            شعار
                        </div>
                    @endif
                    
                    <!-- ✅ التعديل المطلوب: عرض 250px + خط أكبر + توسيط -->
                    <p style="font-family: 'Georgia', serif; font-size: 18px !important; color: #1a5f7a; margin: 5px 0; width: 250px; margin-left: auto; margin-right: auto; text-align: center; line-height: 0.3;">
                        Association of Civil and
                    </p>
                    <p style="font-family: 'Georgia', serif; font-size: 17px !important; color: #1a5f7a; margin: 5px 0; width: 250px; margin-left: auto; margin-right: auto; text-align: center; line-height: 0.5;">
                        Architectural Engineering
                    </p>
                </div>
                
                <div class="main-content">
                    <p class="present-text" style="font-family: cursive !important;">Certify that</p>
                    
                    <div class="recipient-name">
                        {{ $student['student_name'] ?? 'اسم الطالب' }}
                    </div>
                    
                    <p class="completion-text" style="margin-top: -12px;">
                        Has Successfully Completed
                    </p>
                    
                    <div class="course-name">
                        {{ $student['course_name'] }}
                    </div>
                    <br>
                    <div class="course-date">
                       From {{ $student['start_date'] }}
                    </div>
                    <div class="course-date">
                       till {{ $student['end_date'] }}
                    </div>
                    <!-- استبدل السطر الثابت بهذا -->
                    <div class="course-date">
                        ( Duration: {{ $student['total_hours'] ?? 0 }} Hours)
                    </div>
                    <br>
                    <div class="course-date">
                       Passing through the following Topics :
                    </div>

                    <!-- Program Stages Section -->
                    @if(isset($student['program_stages']) && $student['program_stages']->count() > 0)
                    <div>
                        @foreach($student['program_stages'] as $stageIndex => $stage)
                            <strong style="color: #1a5f7a;margin-bottom: 15px !important;">{{ $stage['title'] }}</strong>
                            <br>
                        @endforeach
                        
                        <!-- Completion Summary -->
                        <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px; text-align: center;">
                            <strong style="color: #1a5f7a;">
                               ( Grade {{ $student['average_grade'] ?? 0 }}% )
                            </strong>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="seal">
                    @if($student['signature_image'] && file_exists($student['signature_image']))
                        <img src="{{ $student['signature_image'] }}" style="max-width: 800px !important; width: 100% !important; margin-top: 20px;" alt="التوقيع" class="logo">
                    @else
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background: #1a5f7a; border-radius: 50%; text-align: center; line-height: 80px; color: #fff; font-size: 32px; font-weight: bold;">
                            ختم
                        </div>
                    @endif    
                </div>
                
                <div class="signatures">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-name">مدير التدريب</div>
                        <div class="signature-title">Training Manager</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-name">المدير التنفيذي</div>
                        <div class="signature-title">Executive Director</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
    @endforeach
</body>
</html>
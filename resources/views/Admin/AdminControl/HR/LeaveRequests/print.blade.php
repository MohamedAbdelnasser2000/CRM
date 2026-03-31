<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('hr.LeaveRequestForm') }} #{{ $leaveRequest->id }}</title>
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #2d3748;
            --border-color: #cbd5e0;
            --light-bg: #f7fafc;
            --text-color: #1a202c;
            --signature-height: 50px;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', 'Traditional Arabic', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            padding: 20px;
            background: #fff;
            color: var(--text-color);
            line-height: 1.6;
            font-size: 14px;
            max-width: 210mm;
            margin: 0 auto;
        }
        
        .document-wrapper {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 30px;
            background: #fff;
            position: relative;
        }
        
        /* Header Styles */
        .document-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-color);
            margin-bottom: 25px;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-logo {
            font-size: 20px;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .company-name {
            font-size: 16px;
            color: var(--secondary-color);
        }
        
        .document-title {
            text-align: center;
            flex: 2;
        }
        
        .document-title h1 {
            font-size: 22px;
            color: var(--primary-color);
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .document-meta {
            font-size: 12px;
            color: #718096;
        }
        
        .document-id {
            text-align: left;
            flex: 1;
            text-align: left;
        }
        
        .form-number {
            font-weight: bold;
            color: var(--primary-color);
        }
        
        /* Section Styles */
        .section {
            margin-bottom: 25px;
            padding: 15px;
            background: var(--light-bg);
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }
        
        .section-title {
            font-weight: bold;
            font-size: 15px;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--primary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title::before {
            content: "●";
            font-size: 12px;
        }
        
        /* Field Styles */
        .field-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 12px;
        }
        
        .field {
            flex: 1;
            min-width: 200px;
        }
        
        .field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--secondary-color);
            font-size: 13px;
        }
        
        .field-value {
            padding: 8px 12px;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            min-height: 36px;
            display: flex;
            align-items: center;
            font-size: 14px;
        }
        
        .field-value.empty {
            color: #a0aec0;
            font-style: italic;
        }
        
        /* Leave Type Checkboxes */
        .leave-types {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 10px 0;
        }
        
        .leave-type-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 13px;
        }
        
        .leave-type-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary-color);
        }
        
        .leave-type-item input[type="checkbox"]:disabled {
            opacity: 0.6;
        }
        
        .leave-type-item.checked {
            background: #ebf8ff;
            border-color: var(--primary-color);
            font-weight: 600;
        }
        
        /* Signature Block */
        .signature-block {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed var(--border-color);
        }
        
        .signature-item {
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }
        
        .signature-line {
            width: 100%;
            height: var(--signature-height);
            border-bottom: 2px solid var(--secondary-color);
            margin-bottom: 8px;
            position: relative;
        }
        
        .signature-label {
            font-size: 12px;
            color: var(--secondary-color);
            margin-top: 5px;
        }
        
        .signature-date {
            font-size: 12px;
            color: #718096;
            margin-top: 3px;
        }
        
        /* Notes Section */
        .notes-section {
            margin-top: 25px;
            padding: 12px 15px;
            background: #fffbeb;
            border: 1px solid #f6e05e;
            border-radius: 4px;
            font-size: 13px;
            color: #92400e;
        }
        
        .notes-section::before {
            content: "📋 ";
        }
        
        /* Print Controls */
        .print-controls {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .btn {
            display: inline-block;
            padding: 10px 25px;
            margin: 0 8px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: #fff;
        }
        
        .btn-primary:hover {
            background: #2c5282;
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: var(--secondary-color);
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
        }
        
        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            color: rgba(26, 54, 93, 0.05);
            font-weight: bold;
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }
        
        /* Print Media Query */
        @media print {
            body {
                padding: 10mm;
                margin: 0;
                font-size: 13px;
            }
            
            .document-wrapper {
                border: none;
                padding: 0;
                box-shadow: none;
            }
            
            .print-controls,
            .no-print {
                display: none !important;
            }
            
            .section {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            .signature-block {
                page-break-inside: avoid;
            }
            
            @page {
                margin: 10mm;
                size: A4;
            }
        }
        
        /* RTL Specific */
        [dir="rtl"] .document-id {
            text-align: right;
        }
        
        [dir="rtl"] .leave-type-item {
            flex-direction: row-reverse;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ __('hr.Confidential') }}</div>
    
    <div class="document-wrapper">
        <!-- Document Header -->
        <div class="document-header">
            <div class="company-info">
                <div class="company-logo">ENSKIPA</div>
                <div class="company-name">{{ config('app.name', 'ENSKIPA HR') }}</div>
            </div>
            
            <div class="document-title">
                <h1>{{ __('hr.LeaveRequestForm') }}</h1>
                <div class="document-meta">{{ __('hr.OfficialDocument') }}</div>
            </div>
            
            <div class="document-id">
                <div>{{ __('hr.FormNumber') }}: <span class="form-number">HR-LV-{{ str_pad($leaveRequest->id, 6, '0', STR_PAD_LEFT) }}</span></div>
                <div>{{ __('hr.IssueDate') }}: {{ now()->format('d/m/Y') }}</div>
            </div>
        </div>

        <!-- Employee Data Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.EmployeeData') }}</div>
            <div class="field-row">
                <div class="field">
                    <label>{{ __('hr.EmployeeName') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->first_name }} {{ $leaveRequest->staff->last_name }}</div>
                </div>
                <div class="field">
                    <label>{{ __('hr.EmployeeNumber') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->id_number ?? __('hr.NotSpecified') }}</div>
                </div>
            </div>
            <div class="field-row">
                <div class="field">
                    <label>{{ __('hr.JobTitle') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->position ?? __('hr.NotSpecified') }}</div>
                </div>
                <div class="field">
                    <label>{{ __('hr.Department') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->department?->name ?? __('hr.NotSpecified') }}</div>
                </div>
            </div>
        </div>

        <!-- Leave Details Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.LeaveDetails') }}</div>
            
            <div class="field">
                <label>{{ __('hr.LeaveType') }}</label>
                <div class="leave-types">
                    @php
                        $selectedType = $leaveRequest->leaveType->name_ar ?? $leaveRequest->leaveType->name_en;
                        $types = [
                            'annual' => ['ar' => 'سنوية', 'en' => 'Annual'],
                            'casual' => ['ar' => 'عارضة', 'en' => 'Casual'],
                            'sick' => ['ar' => 'مرضية', 'en' => 'Sick'],
                            'unpaid' => ['ar' => 'بدون أجر', 'en' => 'Unpaid'],
                        ];
                    @endphp
                    
                    @foreach($types as $key => $labels)
                        <label class="leave-type-item {{ str_contains($selectedType, $labels['ar']) || str_contains($selectedType, $labels['en']) ? 'checked' : '' }}">
                            <input type="checkbox" 
                                   {{ str_contains($selectedType, $labels['ar']) || str_contains($selectedType, $labels['en']) ? 'checked' : '' }} 
                                   disabled>
                            {{ app()->getLocale() == 'ar' ? $labels['ar'] : $labels['en'] }}
                        </label>
                    @endforeach
                    
                    @if(!collect($types)->contains(fn($t) => str_contains($selectedType, $t['ar']) || str_contains($selectedType, $t['en'])))
                        <label class="leave-type-item checked">
                            <input type="checkbox" checked disabled>
                            {{ __('hr.OtherLeave') }}: {{ $selectedType }}
                        </label>
                    @endif
                </div>
            </div>
            
            <div class="field-row">
                <div class="field">
                    <label>{{ __('hr.StartDate') }}</label>
                    <div class="field-value">{{ $leaveRequest->start_date->format('d / m / Y') }}</div>
                </div>
                <div class="field">
                    <label>{{ __('hr.EndDate') }}</label>
                    <div class="field-value">{{ $leaveRequest->end_date->format('d / m / Y') }}</div>
                </div>
                <div class="field">
                    <label>{{ __('hr.TotalDays') }}</label>
                    <div class="field-value" style="text-align: center; font-weight: bold;">{{ $leaveRequest->total_days }}</div>
                </div>
            </div>
        </div>

        <!-- Leave Reason Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.LeaveReason') }}</div>
            <div class="field-value" style="min-height: 60px; white-space: pre-wrap;">
                {{ $leaveRequest->reason ?? '—' }}
            </div>
        </div>

        <!-- Contact During Leave Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.ContactDuringLeave') }}</div>
            <div class="field-row">
                <div class="field">
                    <label>{{ __('hr.PhoneNumber') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->phone ?? __('hr.NotSpecified') }}</div>
                </div>
                <div class="field">
                    <label>{{ __('hr.Email') }}</label>
                    <div class="field-value">{{ $leaveRequest->staff->email ?? __('hr.NotSpecified') }}</div>
                </div>
            </div>
        </div>

        <!-- Employee Declaration Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.EmployeeDeclaration') }}</div>
            <p style="margin-bottom: 20px; padding: 10px; background: #fff; border-radius: 4px;">
                {{ __('hr.EmployeeDeclarationText') }}
            </p>
            <div class="signature-block">
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.EmployeeSignature') }}</div>
                    <div class="signature-date">{{ $leaveRequest->staff->first_name }} {{ $leaveRequest->staff->last_name }}</div>
                </div>
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.Date') }}</div>
                    <div class="signature-date">{{ now()->format('d / m / Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Direct Manager Approval Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.DirectManagerApproval') }}</div>
            <div class="field-row">
                <div class="field">
                    <label>{{ __('hr.ManagerName') }}</label>
                    <div class="field-value">
                        {{ $leaveRequest->approvedBy?->first_name ?? '' }} {{ $leaveRequest->approvedBy?->last_name ?? '' }}
                    </div>
                </div>
            </div>
            <div class="signature-block">
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.ManagerSignature') }}</div>
                </div>
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.Date') }}</div>
                    <div class="signature-date">
                        {{ $leaveRequest->approved_at?->format('d / m / Y') ?? '........ / ........ / ........' }}
                    </div>
                </div>
            </div>
            <div class="field" style="margin-top: 15px;">
                <label>{{ __('hr.Notes') }}</label>
                <div class="field-value" style="min-height: 40px;"></div>
            </div>
        </div>

        <!-- HR Approval Section -->
        <div class="section">
            <div class="section-title">{{ __('hr.HRApproval') }}</div>
            <div class="signature-block">
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.HRName') }}</div>
                </div>
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.HRSignature') }}</div>
                </div>
                <div class="signature-item">
                    <div class="signature-line"></div>
                    <div class="signature-label">{{ __('hr.Date') }}</div>
                    <div class="signature-date">........ / ........ / ........</div>
                </div>
            </div>
        </div>

        <!-- Notes Footer -->
        <div class="notes-section">
            {{ __('hr.PrintNote') }}
        </div>

        <!-- Print Controls (Hidden when printing) -->
        <div class="print-controls no-print">
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ {{ __('hr.PrintButton') }}
            </button>
            <a href="javascript:window.close()" class="btn btn-secondary">
                ✕ {{ __('hr.CloseButton') }}
            </a>
        </div>
    </div>
</body>
</html>
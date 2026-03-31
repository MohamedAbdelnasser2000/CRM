<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Weekly Sales Agent Performance Report') }}</title>
    <style>
        /* === إعدادات عامة للـ PDF === */
        @page {
            margin: 10mm 5mm 10mm 5mm;
            size: A4 landscape;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
            background: #fff;
        }
        
        .container {
            width: 100%;
            padding: 5px;
        }
        
        /* === الهيدر === */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 3px solid #2c3e50;
            margin-bottom: 15px;
        }
        
        .header .logo {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .header .logo span {
            display: block;
            font-size: 12px;
            color: #7f8c8d;
            font-weight: normal;
        }
        
        .header .report-info {
            text-align: left;
            font-size: 10px;
        }
        
        .header .report-info strong {
            display: block;
            color: #2c3e50;
            font-size: 14px;
            margin-bottom: 3px;
        }
        
        .period-badge {
            display: inline-block;
            background: #3498db;
            color: #fff;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 10px;
            margin-top: 5px;
        }
        
        /* === بطاقات الإحصائيات === */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }
        
        .stat-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 3px;
        }
        
        .stat-card .label {
            font-size: 9px;
            color: #6c757d;
            text-transform: uppercase;
        }
        
        .stat-card.highlight .value {
            color: #27ae60;
        }
        
        .stat-card.warning .value {
            color: #e67e22;
        }
        
        .stat-card.danger .value {
            color: #e74c3c;
        }
        
        /* === جدول الأداء === */
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #2c3e50;
            padding: 8px 0;
            margin-bottom: 8px;
            border-bottom: 2px solid #3498db;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }
        
        th {
            background: #2c3e50;
            color: #fff;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #1a252f;
        }
        
        td {
            padding: 5px 4px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tr:hover {
            background: #e8f4f8;
        }
        
        .rank-badge {
            display: inline-block;
            width: 22px;
            height: 22px;
            line-height: 22px;
            border-radius: 50%;
            background: #3498db;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
        }
        
        .rank-badge.gold { background: #f1c40f; color: #2c3e50; }
        .rank-badge.silver { background: #95a5a6; }
        .rank-badge.bronze { background: #cd7f32; }
        
        .agent-name {
            text-align: right;
            font-weight: 500;
            padding-right: 8px;
        }
        
        .agent-id {
            font-size: 8px;
            color: #6c757d;
            display: block;
        }
        
        /* === أعمدة النسب المئوية === */
        .progress-bar {
            width: 100%;
            height: 6px;
            background: #ecf0f1;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 3px;
        }
        
        .progress-fill {
            height: 100%;
            background: #27ae60;
            border-radius: 3px;
        }
        
        .progress-fill.low { background: #e74c3c; }
        .progress-fill.medium { background: #f39c12; }
        
        /* === أفضل الوكلاء === */
        .top-agents {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }
        
        .top-list {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
        }
        
        .top-list h4 {
            font-size: 11px;
            color: #2c3e50;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .top-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 0;
            font-size: 10px;
        }
        
        .top-item .rank {
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            border-radius: 4px;
            background: #3498db;
            color: #fff;
            font-size: 9px;
            margin-left: 6px;
        }
        
        .top-item .name {
            flex: 1;
            font-weight: 500;
        }
        
        .top-item .metric {
            font-weight: bold;
            color: #27ae60;
        }
        
        /* === الفوتر === */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 9px;
            color: #6c757d;
        }
        
        .footer .generated {
            margin-bottom: 3px;
        }
        
        .footer .signature {
            margin-top: 15px;
            display: flex;
            justify-content: space-around;
        }
        
        .signature-box {
            text-align: center;
            width: 40%;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin: 20px 0 5px;
            padding-top: 3px;
            font-size: 10px;
            font-weight: 500;
        }
        
        /* === مساعدات === */
        .text-success { color: #27ae60; }
        .text-warning { color: #f39c12; }
        .text-danger { color: #e74c3c; }
        .text-muted { color: #6c757d; }
        .fw-bold { font-weight: bold; }
        .text-center { text-align: center; }
        .text-end { text-align: left; }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 500;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        
        /* === طباعة الأرقام === */
        .num {
            direction: ltr;
            display: inline-block;
            unicode-bidi: embed;
        }
    </style>
</head>
<body>
    <div class="container">
        
        {{-- الهيدر --}}
        <div class="header">
            <div class="logo">
                {{ config('app.name', 'Enskipa') }}
                <span>{{ __('Sales Management System') }}</span>
            </div>
            <div class="report-info">
                <strong>{{ __('Weekly Performance Report') }}</strong>
                <div class="period-badge">
                    {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}
                </div>
                <div style="margin-top: 5px; font-size: 9px;">
                    {{ __('Generated') }}: {{ now()->format('Y-m-d H:i') }}
                </div>
            </div>
        </div>

        {{-- بطاقات الإحصائيات --}}
        <div class="stats-grid">
            <div class="stat-card">
                <span class="value num">{{ number_format($stats['total_calls_week']) }}</span>
                <span class="label">{{ __('Total Calls') }}</span>
            </div>
            <div class="stat-card highlight">
                <span class="value num">{{ number_format($stats['total_leads_handled']) }}</span>
                <span class="label">{{ __('Leads Handled') }}</span>
            </div>
            <div class="stat-card highlight">
                <span class="value num">{{ number_format($stats['total_conversions']) }}</span>
                <span class="label">{{ __('Conversions') }}</span>
            </div>
            <div class="stat-card {{ $stats['avg_conversion_rate'] >= 50 ? 'highlight' : ($stats['avg_conversion_rate'] >= 25 ? 'warning' : 'danger') }}">
                <span class="value num">{{ number_format($stats['avg_conversion_rate'], 2) }}%</span>
                <span class="label">{{ __('Avg Conversion') }}</span>
            </div>
            <div class="stat-card">
                <span class="value num">{{ number_format($stats['avg_quality_score'], 1) }}/100</span>
                <span class="label">{{ __('Quality Score') }}</span>
            </div>
            <div class="stat-card highlight">
                <span class="value num">{{ number_format($stats['total_revenue'], 2) }}</span>
                <span class="label">{{ __('Revenue') }}</span>
            </div>
            <div class="stat-card">
                <span class="value num">{{ number_format($stats['total_commission'], 2) }}</span>
                <span class="label">{{ __('Commission') }}</span>
            </div>
            <div class="stat-card">
                <span class="value num">{{ $stats['agents_active_this_week'] }}/{{ $stats['total_agents'] }}</span>
                <span class="label">{{ __('Active Agents') }}</span>
            </div>
        </div>

        {{-- جدول أداء الوكلاء --}}
        <div class="section-title">📊 {{ __('Agents Performance Details') }}</div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">#</th>
                    <th style="width: 150px; text-align: right;">{{ __('Agent') }}</th>
                    <th>{{ __('Calls') }}</th>
                    <th>{{ __('Leads') }}</th>
                    <th>{{ __('Converted') }}</th>
                    <th>{{ __('Conv. Rate') }}</th>
                    <th>{{ __('Quality') }}</th>
                    <th>{{ __('Duration') }}</th>
                    <th>{{ __('Revenue') }}</th>
                    <th>{{ __('Commission') }}</th>
                    <th>{{ __('Active Days') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($weeklyPerformance as $index => $perf)
                <tr>
                    <td>
                        <span class="rank-badge 
                            {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                            {{ $perf->weekly_rank }}
                        </span>
                    </td>
                    <td class="agent-name">
                        {{ $perf->agent->name ?? 'N/A' }}
                        <span class="agent-id">#{{ substr($perf->agent_id, 0, 8) }}...</span>
                    </td>
                    <td class="num fw-bold">{{ number_format($perf->total_calls) }}</td>
                    <td class="num">{{ number_format($perf->leads_handled) }}</td>
                    <td class="num text-success fw-bold">{{ number_format($perf->converted_leads) }}</td>
                    <td>
                        <span class="num fw-bold {{ $perf->conversion_rate >= 50 ? 'text-success' : ($perf->conversion_rate >= 25 ? 'text-warning' : 'text-danger') }}">
                            {{ number_format($perf->conversion_rate, 1) }}%
                        </span>
                        <div class="progress-bar">
                            <div class="progress-fill {{ $perf->conversion_rate < 25 ? 'low' : ($perf->conversion_rate < 50 ? 'medium' : '') }}" 
                                 style="width: {{ min($perf->conversion_rate, 100) }}%"></div>
                        </div>
                    </td>
                    <td>
                        <span class="num">{{ number_format($perf->quality_score, 1) }}</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $perf->quality_score }}%"></div>
                        </div>
                    </td>
                    <td class="num">
                        {{ gmdate("i:s", $perf->avg_call_duration_seconds) }}
                    </td>
                    <td class="num fw-bold">{{ number_format($perf->revenue_generated ?? 0, 2) }}</td>
                    <td class="num">{{ number_format($perf->commission_earned ?? 0, 2) }}</td>
                    <td>
                        <span class="badge {{ $perf->active_days >= 5 ? 'badge-success' : ($perf->active_days >= 3 ? 'badge-warning' : 'badge-danger') }}">
                            {{ $perf->active_days }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- أفضل الوكلاء + ملاحظات --}}
        <div class="top-agents">
            {{-- أفضل 3 وكلاء --}}
            <div class="top-list">
                <h4>🏆 {{ __('Top 3 Performers') }}</h4>
                @foreach($weeklyPerformance->take(3) as $index => $top)
                <div class="top-item">
                    <div style="display: flex; align-items: center;">
                        <span class="rank">{{ $index + 1 }}</span>
                        <span class="name">{{ $top->agent->name ?? 'Agent #'.substr($top->agent_id, 0, 6) }}</span>
                    </div>
                    <span class="metric">{{ number_format($top->conversion_rate, 1) }}%</span>
                </div>
                @endforeach
            </div>

            {{-- ملخص سريع --}}
            <div class="top-list">
                <h4>📋 {{ __('Weekly Summary') }}</h4>
                <div class="top-item">
                    <span>{{ __('Best Conversion') }}:</span>
                    <span class="text-success fw-bold num">
                        {{ number_format($weeklyPerformance->max('conversion_rate') ?? 0, 2) }}%
                    </span>
                </div>
                <div class="top-item">
                    <span>{{ __('Best Quality') }}:</span>
                    <span class="text-success fw-bold num">
                        {{ number_format($weeklyPerformance->max('quality_score') ?? 0, 2) }}/100
                    </span>
                </div>
                <div class="top-item">
                    <span>{{ __('Avg Call Duration') }}:</span>
                    <span class="num">
                        {{ gmdate("i:s", $stats['avg_call_duration_seconds'] ?? 0) }}
                    </span>
                </div>
                <div class="top-item">
                    <span>{{ __('Total Revenue') }}:</span>
                    <span class="fw-bold num">{{ number_format($stats['total_revenue'] ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- الوكلاء غير النشطين (إن وجدوا) --}}
        @if(isset($inactiveAgents) && $inactiveAgents->count() > 0)
        <div style="margin-top: 15px; padding: 8px; background: #fff3cd; border-radius: 4px; border: 1px solid #ffeaa7;">
            <strong style="color: #856404;">⚠️ {{ __('Inactive Agents This Week') }}:</strong>
            <span class="num" style="color: #856404; margin-right: 5px;">{{ $inactiveAgents->count() }}</span>
            <span style="font-size: 9px; color: #6c757d;">
                ({{ __('Agents with zero calls in the selected period') }})
            </span>
        </div>
        @endif

        {{-- الفوتر --}}
        <div class="footer">
            <div class="generated">
                {{ __('Report generated automatically by') }} {{ config('app.name', 'Enskipa') }} 
                {{ __('System') }} | {{ now()->format('Y-m-d H:i:s') }}
            </div>
            <div class="signature">
                <div class="signature-box">
                    <div class="signature-line">{{ __('Sales Manager') }}</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">{{ __('System Administrator') }}</div>
                </div>
            </div>
            <div style="margin-top: 10px; font-size: 8px; color: #999;">
                {{ __('This report is confidential and intended for internal use only.') }}
            </div>
        </div>

    </div>
</body>
</html>
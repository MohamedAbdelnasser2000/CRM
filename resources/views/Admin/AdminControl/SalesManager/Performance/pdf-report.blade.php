<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Sales Agent Performance Report') }} - {{ $selectedDate->format('Y-m-d') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
            direction: rtl;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #dc3545;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #dc3545;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            border: 2px solid #dc3545;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            background-color: #fff9f9;
        }
        .stat-card h3 {
            font-size: 24px;
            color: #dc3545;
            margin-bottom: 5px;
        }
        .stat-card p {
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background-color: #dc3545;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
        }
        table td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 11px;
            color: #666;
        }
        .no-activity {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('Sales Agent Performance Report') }}</h1>
        <p>{{ __('Date: :date', ['date' => $selectedDate->format('F d, Y')]) }}</p>
        <p>{{ __('Generated at: :time', ['time' => now()->format('F d, Y - h:i A')]) }}</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>{{ $stats['total_calls_today'] }}</h3>
            <p>{{ __('Total Calls') }}</p>
        </div>
        <div class="stat-card">
            <h3>{{ $stats['total_conversions'] }}</h3>
            <p>{{ __('Conversions') }}</p>
        </div>
        <div class="stat-card">
            <h3>{{ number_format($stats['avg_conversion_rate'], 1) }}%</h3>
            <p>{{ __('Avg. Conversion Rate') }}</p>
        </div>
        <div class="stat-card">
            <h3>{{ number_format($stats['avg_quality_score'], 1) }}%</h3>
            <p>{{ __('Avg. Quality Score') }}</p>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>{{ number_format($stats['total_revenue'], 2) }} EGP</h3>
            <p>{{ __('Total Revenue') }}</p>
        </div>
        <div class="stat-card">
            <h3>{{ number_format($stats['total_commission'], 2) }} EGP</h3>
            <p>{{ __('Total Commission') }}</p>
        </div>
        <div class="stat-card">
            <h3>
                @php
                    $avgDuration = $stats['avg_call_duration_seconds'] ?? 0;
                    $minutes = floor($avgDuration / 60);
                    $seconds = $avgDuration % 60;
                @endphp
                {{ sprintf('%02d:%02d', $minutes, $seconds) }}
            </h3>
            <p>{{ __('Avg. Call Duration') }}</p>
        </div>
        <div class="stat-card">
            <h3>{{ $stats['total_agents'] }}</h3>
            <p>{{ __('Total Agents') }}</p>
        </div>
    </div>
    
    <h2 style="margin: 25px 0 15px; color: #dc3545; text-align: center;">{{ __('Detailed Agent Performance') }}</h2>
    
    <table>
        <thead>
            <tr>
                <th>{{ __('Agent') }}</th>
                <th>{{ __('Calls') }}</th>
                <th>{{ __('L-H') }}</th>
                <th>{{ __('Conv.') }}</th>
                <th>{{ __('Revenue') }}</th>
                <th>{{ __('C-R %') }}</th>
                <th>{{ __('Q-S %') }}</th>
                <th>{{ __('Rank') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($todayPerformance as $perf)
            <tr class="{{ $perf->total_calls == 0 ? 'no-activity' : '' }}">
                <td>{{ $perf->agent->name }}</td>
                <td>{{ $perf->total_calls }}</td>
                <td>{{ $perf->leads_handled }}</td>
                <td>{{ $perf->converted_leads }}</td>
                <td>{{ number_format($perf->revenue_generated, 2) }} EGP</td>
                <td>{{ number_format($perf->conversion_rate, 1) }}%</td>
                <td>{{ $perf->quality_score }}%</td>
                <td>{{ $perf->daily_rank ?? __('N/A') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>{{ __('This report is generated automatically from the Sales Agent Performance Dashboard.') }}</p>
        <p>{{ __('System: Sales Management System') }} | {{ now()->format('Y') }} &copy;</p>
    </div>
</body>
</html>
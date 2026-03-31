<?php

namespace App\Http\Controllers\Admin\HR\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminWorkSession;

class RemoteWorkController extends Controller
{
    /**
     * ✅ بدء جلسة عمل عن بُعد
     */
    // في دالة startRemoteWork():
public function startRemoteWork(Request $request)
{
    $admin = Auth::guard('admin')->user();
    
    if (!$admin) {
        return response()->json(['error' => 'غير مسجل الدخول'], 401);
    }
    
    // ✅ التحقق من وجود جلسة نشطة اليوم لمنع التكرار
    $todaySession = $admin->todayWorkSession;
    if ($todaySession && $todaySession->logout_time === null) {
        return response()->json([
            'success' => 'جلسة العمل عن بُعد نشطة بالفعل',
            'session' => [
                'id' => $todaySession->id,
                'login_time' => $todaySession->login_time,
                'ip_address' => $todaySession->ip_address,
            ]
        ], 200);
    }
    
    // بدء الجلسة (الدالة تتعامل مع منع التكرار داخلياً)
    $session = $admin->startWorkSession('remote', $request->input('notes'));
    
    return response()->json([
        'success' => 'تم بدء جلسة العمل عن بُعد',
        'session' => [
            'id' => $session->id,
            'login_time' => $session->login_time,
            'ip_address' => $session->ip_address,
        ]
    ]);
}
    
    /**
     * ✅ إنهاء جلسة العمل عن بُعد
     */
    public function endRemoteWork(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return response()->json(['error' => 'غير مسجل الدخول'], 401);
        }
        
        $ended = $admin->endWorkSession();
        
        if (!$ended) {
            return response()->json(['error' => 'لا توجد جلسة نشطة لإنهائها'], 400);
        }
        
        return response()->json([
            'success' => 'تم إنهاء جلسة العمل',
            'duration' => $admin->last_session_duration_minutes . ' دقائق',
        ]);
    }
    
    /**
     * ✅ عرض جلسات العمل لمسؤول (لصفحة الملف الشخصي)
     */
    public function getSessions(Request $request, string $adminUuid)
    {
        $authAdmin = Auth::guard('admin')->user();
        
        // التحقق من الصلاحية: يمكن للمسؤول رؤية جلساته فقط، أو للـ HR/SuperAdmin رؤية الجميع
        if ($authAdmin->uuid !== $adminUuid && !$authAdmin->is_super_admin) {
            abort(403, 'غير مصرح لك بعرض جلسات هذا المسؤول');
        }
        
        $period = $request->get('period', 'month');
        $admin = \App\Models\Admin::where('uuid', $adminUuid)->firstOrFail();
        
        $query = $admin->workSessions()->with('creator')->completed();
        
        if ($period === 'today') {
            $query->whereDate('login_time', today());
        } elseif ($period === 'week') {
            $query->whereBetween('login_time', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereBetween('login_time', [now()->startOfMonth(), now()->endOfMonth()]);
        }
        
        $sessions = $query->latest()->paginate(20);
        
        return response()->json([
            'sessions' => $sessions,
            'stats' => $admin->getWorkSessionStats($period),
        ]);
    }
    
    /**
     * ✅ تقرير إجمالي ساعات العمل عن بُعد
     */
    public function getRemoteWorkReport(Request $request)
    {
        $authAdmin = Auth::guard('admin')->user();
        
        if (!$authAdmin->hasPermission('view_attendance_reports') && !$authAdmin->is_super_admin) {
            abort(403, 'غير مصرح لك بعرض التقارير');
        }
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        
        $report = \App\Models\AdminWorkSession::selectRaw('
            admin_id,
            COUNT(*) as total_sessions,
            SUM(duration_minutes) as total_minutes,
            AVG(duration_minutes) as avg_session_minutes
        ')
        ->where('work_mode', 'remote')
        ->whereNotNull('logout_time')
        ->whereBetween('login_time', [$startDate, $endDate])
        ->groupBy('admin_id')
        ->with('admin:id,uuid,name,position')
        ->get()
        ->map(function($item) {
            return [
                'admin' => $item->admin,
                'total_sessions' => $item->total_sessions,
                'total_hours' => round($item->total_minutes / 60, 2),
                'avg_session_minutes' => round($item->avg_session_minutes ?? 0, 0),
            ];
        });
        
        return response()->json([
            'period' => ['start' => $startDate, 'end' => $endDate],
            'data' => $report,
            'summary' => [
                'total_admins' => $report->count(),
                'total_remote_hours' => round($report->sum('total_hours'), 2),
            ]
        ]);
    }
}
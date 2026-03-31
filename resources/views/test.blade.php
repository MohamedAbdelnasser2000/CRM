<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار الإشعارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0"><i class="fas fa-bell me-2"></i> اختبار نظام الإشعارات</h2>
            </div>
            <div class="card-body">
                @if(auth()->guard('admin')->check())
                    <div class="alert alert-success">
                        <h4>مرحباً، {{ auth()->guard('admin')->user()->name }}!</h4>
                        <p>أنت مسجل الدخول كـ <strong>{{ auth()->guard('admin')->user()->position }}</strong></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope me-2"></i> عدد الإشعارات غير المقروءة:</h5>
                        <div class="display-1 text-primary fw-bold">{{ $unreadNotificationsCount ?? 0 }}</div>
                    </div>
                    
                    <div>
                        <h5><i class="fas fa-list me-2"></i> آخر 10 إشعارات:</h5>
                        @if($notifications->count() > 0)
                            <ul class="list-group mt-3">
                                @foreach($notifications as $notification)
                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="ms-2 me-auto">
                                            <div class="fw-bold">{{ $notification->data['title'] ?? 'إشعار' }}</div>
                                            {{ $notification->data['message'] ?? 'لا يوجد وصف' }}
                                            <br>
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        @if(!$notification->read_at)
                                            <span class="badge bg-danger rounded-pill">جديد</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-inbox me-2"></i> لا توجد إشعارات حتى الآن
                            </div>
                        @endif
                    </div>
                @else
                    <div class="alert alert-warning">
                        <h4><i class="fas fa-user-lock me-2"></i> لم تقم بتسجيل الدخول!</h4>
                        <p>الرجاء <a href="{{ route('login') }}" class="text-decoration-underline">تسجيل الدخول</a> كمسؤول لرؤية الإشعارات.</p>
                    </div>
                @endif
            </div>
            <div class="card-footer text-center">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> العودة
                </a>
            </div>
        </div>
    </div>
</body>
</html>
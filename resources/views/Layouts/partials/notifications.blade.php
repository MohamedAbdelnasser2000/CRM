<!-- Notification Bell -->
<div class="dropdown">
    <button class="btn btn-outline-secondary position-relative" 
            type="button" 
            id="notificationDropdown" 
            data-bs-toggle="dropdown" 
            aria-expanded="false">
        <i class="fas fa-bell"></i>
        @if($unreadNotificationsCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadNotificationsCount }}
                <span class="visually-hidden">إشعارات غير مقروءة</span>
            </span>
        @endif
    </button>

    <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notificationDropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
        <li class="dropdown-header bg-light py-2">
            <h6 class="m-0">الإشعارات <small class="text-muted">({{ $unreadNotificationsCount }})</small></h6>
        </li>
        
        @forelse($notifications as $notification)
            <li>
                <a class="dropdown-item {{ $notification->read_at ? '' : 'bg-light' }} py-3 px-3" 
                   href="{{ $notification->data['url'] ?? '#' }}"
                   onclick="event.preventDefault(); markAsRead('{{ $notification->id }}'); window.location.href='{{ $notification->data['url'] ?? '#' }}'">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 me-2">
                            <span class="fs-4">{{ $notification->data['icon'] ?? '🔔' }}</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <strong class="text-dark">{{ $notification->data['title'] ?? 'إشعار' }}</strong>
                                <small class="text-muted">
                                    {{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <p class="mb-1 text-muted small">{{ $notification->data['message'] ?? '' }}</p>
                            
                            @if(isset($notification->data['lead_name']))
                                <small class="text-primary">
                                    <i class="fas fa-user me-1"></i> {{ $notification->data['lead_name'] }}
                                </small>
                            @endif
                            
                            @if(isset($notification->data['time_description']))
                                <small class="text-warning ms-2">
                                    <i class="fas fa-clock me-1"></i> {{ $notification->data['time_description'] }}
                                </small>
                            @endif
                        </div>
                    </div>
                </a>
                <hr class="my-0">
            </li>
        @empty
            <li>
                <div class="dropdown-item text-center py-3">
                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">لا توجد إشعارات</p>
                </div>
            </li>
        @endforelse
        
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-center text-primary" href="{{ route('notifications.index') }}">
                <i class="fas fa-eye me-1"></i> عرض الكل
            </a>
        </li>
    </ul>
</div>

<script>
function markAsRead(notificationId) {
    fetch('/notifications/' + notificationId + '/read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    });
}
</script>
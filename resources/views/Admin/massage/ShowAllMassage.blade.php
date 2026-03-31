<!doctype html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <title>{{ __('admin.admin_dashboard') }} | AESPsychoPro</title>
    
    <!-- Favicon -->
    <link href="{{ asset('../dist/img/logo1.png') }}" rel="icon">
    <link href="{{ asset('../dist/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/../dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vendor CSS Files -->
    <link href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    
    <link href="{{ asset('../dist/css/Admin.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/css/catogry.css') }}" rel="stylesheet">

    <style>
  

        /* Messages Table */
        .message-card { width: 100%;background: rgba(255,255,255,0.15); border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
         .sender-info span {   margin-bottom: 5px; }
        .message-content h4 { margin-bottom: 10px; font-weight: 600; }
        .message-footer { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-top: 15px; }
        .status-form select { border-radius: 8px; padding: 5px 10px; margin-right: 10px; }
        .status-form button.btn-save { background-color: #3b82f6; color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: background 0.3s; }
        .status-form button.btn-save:hover { background-color: #2563eb; }
        .badge-pending { background-color: #facc15; color: #fff; padding: 3px 8px; border-radius: 8px; font-size: 12px; }
        .badge-read { background-color: #10b981; color: #fff; padding: 3px 8px; border-radius: 8px; font-size: 12px; }
        .badge-replied { background-color: #3b82f6; color: #fff; padding: 3px 8px; border-radius: 8px; font-size: 12px; }
        .dashboard-card { max-width: 500px !important;width: 100% !important; border-radius: 15px; padding: 20px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); height: 50px; min-height: 120px; background-color: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; justify-content: space-between; text-align: center; margin-bottom: 20px; }

    </style>
</head>
<body>
    <!-- Menu Toggle Button (for mobile) -->
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Overlay for mobile menu -->
    <div class="overlay" id="overlay"></div>

    <main>
        <!-- Sidebar -->
         
          
          <nav class="main-menu" id="mainMenu">
              <div class="menu-header text-center">
                  <img src="{{ $admin->avatar ? asset('storage/' . $admin->avatar) : asset('../dist/img/default-avatar.png') }}" 
                      alt="Admin Profile" 
                      class="admin-profile-pic rounded-circle border border-white mb-2" 
                      style="width:80px; height:80px; object-fit:cover;">
                  <h1>{{ $admin->name }}</h1>
                  <div class="admin-status">
                      <span class="status-dot"></span>
                      <!-- نستخدم position إن وُجد، وإلا نستخدم email كخيار احتياطي -->
                      <span class="status-text">
                          {{ $admin->position ?? $admin->email }}
                      </span>
                  </div>
              </div>

              <ul>
                  <!-- Dashboard -->
                  <li class="nav-item active">
                      <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">
                          <i class="fas fa-tachometer-alt nav-icon"></i>
                          <span class="nav-text">{{ __('admin.Dashboard') }}</span>
                      </a>
                  </li>

                  <!-- Our Team -->
                  <li class="nav-item">
                      <a href="{{ route('team.edit') }}">
                          <i class="fas fa-users nav-icon"></i>
                          <span class="nav-text">{{ __('admin.ourteam') }}</span>
                      </a>
                  </li>

                  <!-- Offerings -->
                  <li class="nav-item">
                      <a href="{{ route('offerings.index') }}">
                          <i class="fas fa-users nav-icon"></i>
                          <span class="nav-text">{{ __('admin.offering') }}</span>
                      </a>
                  </li>

                  <!-- Services -->
                  <li class="nav-item">
                      <a href="{{ route('services.create') }}">
                          <i class="fas fa-sliders-h nav-icon"></i>
                          <span class="nav-text">{{ __('admin.services') }}</span>
                      </a>
                  </li>

                  <!-- Blog Management -->
                  <li class="nav-item">
                      <a href="{{ route('blogs.edit') }}">
                          <i class="fas fa-blog nav-icon"></i>
                          <span class="nav-text">{{ __('admin.manage_blog') }}</span>
                      </a>
                  </li>

                  <!-- About Page -->
                  <li class="nav-item">
                      <a href="{{ route('about.edit-search') }}">
                          <i class="fas fa-info-circle nav-icon"></i>
                          <span class="nav-text">{{ __('admin.manage_About') }}</span>
                      </a>
                  </li>

                  <!-- Company Info -->
                  <li class="nav-item">
                      <a href="{{ route('company-info.index') }}">
                          <i class="fas fa-building nav-icon"></i>
                          <span class="nav-text">{{ __('admin.settings') }}</span>
                      </a>
                  </li>

                  <!-- Permissions -->
                  <li class="nav-item">
                      <a href="{{ route('permissions.index') }}">
                          <i class="fas fa-key nav-icon"></i>
                          <span class="nav-text">{{ __('permissions.create') }}</span>
                      </a>
                  </li>

                  <!-- Banner (موجود في أول nav فقط) -->
                  <li class="nav-item">
                      <a href="{{ route('banners.index') }}">
                          <i class="fas fa-image nav-icon"></i> <!-- غيرت الأيقونة لأن "key" غير مناسبة -->
                          <span class="nav-text">{{ __('admin.banner') }}</span>
                      </a>
                  </li>

                  <!-- Admin Management -->
                  <li class="nav-item">
                      <a href="{{ route('edit') }}">
                          <i class="fas fa-user-shield nav-icon"></i> <!-- أيقونة أفضل من building -->
                          <span class="nav-text">{{ __('admin.Admin') }}</span>
                      </a>
                  </li>

                  <!-- Edit Profile (مع توحيد استخدام uuid) -->
                  <li class="nav-item">
                      @if(Auth::guard('admin')->id() == $admin->id || Auth::guard('admin')->user()->is_super_admin)
                          <a href="{{ route('update-your-profile', $admin->uuid) }}">
                              <i class="fas fa-user-cog nav-icon"></i>
                              <span class="nav-text">{{ __('admin.edit_profile') }}</span>
                          </a>
                      @endif
                  </li>

                  <!-- Roles (موجود في بعض النسخ) -->
                  <li class="nav-item">
                      @if(Auth::guard('admin')->id() == $admin->id || Auth::guard('admin')->user()->is_super_admin)
                          <a href="{{ route('roles.index') }}">
                              <i class="fas fa-users-cog nav-icon"></i>
                              <span class="nav-text">{{ __('admin.roles_management') }}</span>
                          </a>
                      @endif
                  </li>

                  <!-- Logout -->
                  <li class="nav-item logout">
                      <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();" class="nav-link">
                          <i class="fas fa-sign-out-alt me-1"></i> {{ __('admin.logout') }}
                      </a>
                      <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                          @csrf
                      </form>
                  </li>
              </ul>
          </nav>

        <!-- Dashboard Content -->
        <section class="content">
            <!-- Search Box -->
            <div class="search-container d-flex justify-content-between align-items-center mb-4">
                <form action="{{ route('admin.search_Orders') }}" method="GET" class="search-form flex-grow-1 d-flex me-3">
                    @csrf
                    <div class="input-group flex-nowrap">
                        <input class="form-control me-2" type="search" name="search" placeholder="بحث..." value="{{ $searchQuery ?? '' }}">
                        <button type="submit" class="btn btn-primary rounded-end px-3">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Dashboard Cards -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="dashboard-card">
                        <div class="card-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="counter">{{ $stats['pending'] ?? 0 }}</div>
                        <div>Pending</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="dashboard-card">
                        <div class="card-icon bg-success text-white d-flex align-items-center justify-content-center rounded-circle">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="counter">{{ $stats['paid'] ?? 0 }}</div>
                        <div>Paid</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="dashboard-card">
                        <div class="card-icon bg-primary text-white d-flex align-items-center justify-content-center rounded-circle">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="counter">{{ $stats['shipped'] ?? 0 }}</div>
                        <div>Shipped</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="dashboard-card">
                        <div class="card-icon bg-danger text-white d-flex align-items-center justify-content-center rounded-circle">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="counter">{{ $stats['cancelled'] ?? 0 }}</div>
                        <div>Cancelled</div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            @foreach($contacts as $contact)
                @php
                    $createdAt = \Carbon\Carbon::parse($contact->created_at)->locale(app()->getLocale())->translatedFormat('F j, Y g:i a');
                    $readAt = $contact->read_at ? \Carbon\Carbon::parse($contact->read_at)->locale(app()->getLocale())->translatedFormat('F j, Y g:i a') : null;
                    $statusClass = 'badge-pending';
                    if ($contact->status === 'read') $statusClass = 'badge-read';
                    if ($contact->status === 'replied') $statusClass = 'badge-replied';
                    $textDirection = app()->getLocale() == 'ar' ? 'rtl' : 'ltr';
                    $cardClass = $contact->status === 'pending' ? 'unread' : '';
                    $updatedAt = \Carbon\Carbon::parse($contact->read_at)->locale(app()->getLocale())->translatedFormat('F j, Y g:i a');
                @endphp
                <div class="message-card {{ $cardClass }}" dir="{{ $textDirection }}">
                    <div class="message-header d-flex justify-content-between flex-wrap">
                        <div class="sender-info">
                            <span class="sender-name fw-bold">{{ $contact->name }}</span>
                            <span class="sender-email"><i class="fas fa-envelope me-1"></i>{{ $contact->email }}</span>
                            @if($contact->phone)
                            <span class="sender-phone"><i class="fas fa-phone me-1"></i>{{ $contact->phone }}</span>
                            @endif
                        </div>
                        <div class="message-meta text-end">
                            <span class="message-date"><i class="far fa-clock me-1"></i>{{ $createdAt }}</span>
                            <span class="badge {{ $statusClass }}">{{ ucfirst($contact->status) }}</span>
                        </div>
                    </div>
                    <div class="message-content mt-2">
                        <h4>{{ $contact->subject }}</h4>
                        <p>{{ $contact->message }}</p>
                    </div>
                    <div class="message-footer mt-3 d-flex flex-wrap justify-content-between align-items-center">
                        <span><i class="fas fa-network-wired me-1"></i>IP: {{ $contact->ip_address }}</span>
                        <form class="status-form d-flex align-items-center mt-2" method="POST" action="{{ route('admin.messages.update-status', $contact->id) }}">
                            @csrf
                            @method('PUT')
                            <select class="status-select form-select me-2" name="status">
                                <option value="pending" {{ $contact->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="read" {{ $contact->status === 'read' ? 'selected' : '' }}>Read</option>
                                <option value="replied" {{ $contact->status === 'replied' ? 'selected' : '' }}>Replied</option>
                            </select>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-1"></i> Save
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </section>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/../dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const mainMenu = document.getElementById('mainMenu');
        const overlay = document.getElementById('overlay');

        menuToggle.addEventListener('click', () => {
            mainMenu.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', () => {
            mainMenu.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
</body>
</html>

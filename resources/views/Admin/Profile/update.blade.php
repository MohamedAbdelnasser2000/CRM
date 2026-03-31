<!doctype html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <title>{{ __('admin.admin_dashboard') }} | AESPsychoPro</title>
    
    <link rel="icon" href="{{ asset('../dist/img/logo.png') }}" type="image/x-icon" />
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset('../dist/css/Admin.css') }}" rel="stylesheet">
    <style>
        .card {
            background-color: var(--card-bg);
            border-radius: 15px;
            box-shadow: var(--shadow);
            padding: 30px;
            width: 100%; 
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .card-icon {
            width: 60px;
            height: 60px;
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-right: 15px;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }
    </style>

</head>
<body>
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>
    <div class="overlay" id="overlay"></div>

    <main>
          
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
    <section class="content container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0">
                    <i class="fas fa-user-edit me-2"></i>{{ __('admin.edit_admin_profile') }}
                </h3> 
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.admin.UpdateAdminprofile', $admin->uuid) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information -->
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>{{ __('admin.basic_information') }}</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>{{ __('admin.full_name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label>{{ __('admin.phone') }}</label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone', $admin->phone) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label>{{ __('admin.email') }}</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label>{{ __('admin.gender') }}</label>
                                <select name="gender" class="form-control" required>
                                    <option value="male" {{ old('gender', $admin->gender)=='male' ? 'selected':'' }}>{{ __('admin.male') }}</option>
                                    <option value="female" {{ old('gender', $admin->gender)=='female' ? 'selected':'' }}>{{ __('admin.female') }}</option>
                                </select>
                            </div>

                            <!-- Avatar -->
                            <div class="col-md-6">
                                <label>{{ __('admin.avatar') }}</label>
                                <input type="file" name="avatar" class="form-control" accept="image/*">
                                @if($admin->avatar)
                                    <img src="{{ asset('storage/' . $admin->avatar) }}" class="img-thumbnail mt-2" style="width:100px;height:100px;">
                                @endif
                            </div>

                            <!-- Active & Super Admin -->
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ old('is_active', $admin->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ __('admin.active') }}</label>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" name="is_super_admin" value="1" class="form-check-input" {{ old('is_super_admin', $admin->is_super_admin) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ __('admin.super_admin') }}</label>
                                </div>
                            </div>

                            <!-- Roles -->
                            <div class="col-12">
                                <label>{{ __('admin.roles') }}</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($roles as $role)
                                        <div class="form-check">
                                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="form-check-input"
                                                {{ in_array($role->id, old('roles', $admin->roles->pluck('id')->toArray())) ? 'checked':'' }}>
                                            <label class="form-check-label">{{ $role->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="fas fa-lock me-2"></i>{{ __('admin.password_section') }}</h5>
                        <p class="text-muted">{{ __('admin.password_optional') }}</p>
                        <div class="row g-3">
                            <div class="col-md-6 position-relative">
                                <label>{{ __('admin.new_password') }}</label>
                                <input type="password" name="password" class="form-control" id="password">
                                <i class="fas fa-eye toggle-password" data-target="password"></i>
                                <small class="form-text text-muted">{{ __('admin.password_requirements') }}</small>
                            </div>
                            <div class="col-md-6 position-relative">
                                <label>{{ __('admin.confirm_password') }}</label>
                                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation">
                                <i class="fas fa-eye toggle-password" data-target="password_confirmation"></i>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>{{ __('admin.update_admin') }}
                        </button>
                        <a href="{{ route('admin.profile.show', $admin->uuid) }}" class="btn btn-secondary" style="    min-width: 20px;">
                            <i class="fas fa-arrow-left me-1"></i>{{ __('admin.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.toggle-password').forEach(function(icon){
        icon.addEventListener('click', function(){
            const target = document.getElementById(this.dataset.target);
            const type = target.getAttribute('type') === 'password' ? 'text' : 'password';
            target.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    });
});
</script>

    </main>

    <script src="{{ asset('../dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
            const passwordField = document.getElementById('password');
            const passwordConfirmationField = document.getElementById('password_confirmation');

            if(togglePassword && passwordField){
                togglePassword.addEventListener('click', function(){
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }

            if(togglePasswordConfirmation && passwordConfirmationField){
                togglePasswordConfirmation.addEventListener('click', function(){
                    const type = passwordConfirmationField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordConfirmationField.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
</body>
</html>

 
<!doctype html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <title>{{ __('admin.admin_dashboard') }} | AESPsychoPro</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('../dist/img/logo.png') }}" type="image/x-icon" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
          crossorigin="anonymous" 
          referrerpolicy="no-referrer" />
    
    <link href="{{ asset('../dist/css/Admin.css') }}" rel="stylesheet">
     
</head>
<body>
    <!-- Menu Toggle Button (for mobile) -->
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Overlay for mobile menu -->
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
        <div class="form-container">
            <h1 class="form-header">{{ __('Admin.AddNewAdmin') }}</h1>
              <form method="POST" action="{{ route('store') }}" 
                    class="admin-form" enctype="multipart/form-data">
                  @csrf

                  <div class="row">
                      <!-- الاسم -->
                      <div class="col-md-6">
                          <div class="form-group mb-3">
                              <label for="name" class="form-label">{{ __('Admin.Name') }}</label>
                              <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name') }}" required>
                              @error('name')
                                  <span class="error-message">{{ $message }}</span>
                              @enderror
                          </div>
                      </div>
 
                  </div>

                  <div class="row">
                      <!-- البريد -->
                      <div class="col-md-6">
                          <div class="form-group mb-3">
                              <label for="email" class="form-label">{{ __('Admin.Email') }}</label>
                              <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email') }}" required>
                              @error('email')
                                  <span class="error-message">{{ $message }}</span>
                              @enderror
                          </div>
                      </div>

                      <!-- الهاتف -->
                      <div class="col-md-6">
                          <div class="form-group mb-3">
                              <label for="phone" class="form-label">{{ __('Admin.Phone') }}</label>
                              <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                    id="phone" name="phone" value="{{ old('phone') }}" required>
                              @error('phone')
                                  <span class="error-message">{{ $message }}</span>
                              @enderror
                          </div>
                      </div>
                  </div>

                  <!-- الجنس -->
                  <div class="form-group mb-3">
                      <label for="gender" class="form-label">{{ __('Admin.Gender') }}</label>
                      <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                          <option value="">{{ __('Admin.SelectGender') }}</option>
                          <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>{{ __('Admin.Male') }}</option>
                          <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>{{ __('Admin.Female') }}</option>
                      </select>
                      @error('gender')
                          <span class="error-message">{{ $message }}</span>
                      @enderror
                  </div>

                  <div class="row">
                      <!-- كلمة المرور -->
                      <div class="col-md-6">
                          <div class="form-group mb-3">
                              <label for="password" class="form-label">{{ __('Admin.Password') }}</label>
                              <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                    id="password" name="password" required>
                              @error('password')
                                  <span class="error-message">{{ $message }}</span>
                              @enderror
                          </div>
                      </div>

                      <!-- تأكيد كلمة المرور -->
                      <div class="col-md-6">
                          <div class="form-group mb-3">
                              <label for="password-confirm" class="form-label">{{ __('Admin.ConfirmPassword') }}</label>
                              <input type="password" class="form-control" id="password-confirm" 
                                    name="password_confirmation" required>
                          </div>
                      </div>
                  </div>

                  <!-- Avatar -->
                  <div class="form-group mb-3">
                      <label for="avatar" class="form-label">{{ __('Admin.Avatar') }}</label>
                      <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                            id="avatar" name="avatar" accept="image/*">
                      @error('avatar')
                          <span class="error-message">{{ $message }}</span>
                      @enderror
                  </div>

                  <!-- Roles -->
                  <div class="form-group mb-3">
                      <label class="form-label">{{ __('Admin.Roles') }}</label>
                      <div class="row">
                          @foreach($roles as $role)
                          <div class="col-md-4 mb-2">
                              <div class="form-check">
                                  <input class="form-check-input" type="checkbox" 
                                        name="roles[]" value="{{ $role->id }}" 
                                        id="role_{{ $role->id }}"
                                        {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                                  <label class="form-check-label" for="role_{{ $role->id }}">
                                      {{ $role->name }}
                                  </label>
                              </div>
                          </div>
                          @endforeach
                      </div>
                      @error('roles')
                          <span class="error-message">{{ $message }}</span>
                      @enderror
                  </div>

                  <!-- Is Active و Is Super Admin -->
                  <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" 
                            {{ old('is_active') ? 'checked' : '' }}>
                      <label class="form-check-label" for="is_active">{{ __('Admin.IsActive') }}</label>
                  </div>

                  <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="is_super_admin" name="is_super_admin" value="1" 
                            {{ old('is_super_admin') ? 'checked' : '' }}>
                      <label class="form-check-label" for="is_super_admin">{{ __('Admin.IsSuperAdmin') }}</label>
                  </div>

                  <!-- الأزرار -->
                  <div class="d-flex justify-content-between mt-4">
                      <button type="submit" class="btn btn-style">
                          <i class="fas fa-plus-circle me-2"></i>{{ __('Admin.Add') }}
                      </button>
                      <a href="{{ url()->previous() }}" class="btn btn-secondary">
                          <i class="fas fa-arrow-left me-2"></i>{{ __('Admin.Cancel') }}
                      </a>
                  </div>
              </form>

        </div>
      </section>
    </main>
     
    <!-- Vendor JS Files -->
    <script src="{{ asset('../dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('../dist/vendor/aos/aos.js') }}" defer></script>
    <script src="{{ asset('../dist/vendor/glightbox/js/glightbox.min.js') }}" defer></script>
    <script src="{{ asset('../dist/vendor/swiper/swiper-bundle.min.js') }}" defer></script>

    <!-- Main JS File -->
    <script>
        // دالة لعرض معاينة الصورة
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.alt = "{{ __('Admin.ImagePreview') }} - " + file.name;
                    preview.style.display = 'block';
                    preview.setAttribute('aria-hidden', 'false');
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.src = "#";
                preview.style.display = 'none';
                preview.setAttribute('aria-hidden', 'true');
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // عناصر DOM
            const navItems = document.querySelectorAll(".nav-item");
            const menuToggle = document.getElementById('menuToggle');
            const mainMenu = document.getElementById('mainMenu');
            const overlay = document.getElementById('overlay');
            
            // وظيفة لتحديد العنصر النشط
            function setActiveNavItem() {
                const currentPath = window.location.pathname.replace(/\/+$/, '');
                
                navItems.forEach(item => {
                    const link = item.querySelector('a');
                    if (link) {
                        let linkPath = new URL(link.href).pathname.replace(/\/+$/, '');
                        
                        if (linkPath === currentPath || 
                            (currentPath.startsWith(linkPath) && linkPath !== '/')) {
                            item.classList.add('active');
                            link.setAttribute('aria-current', 'page');
                        } else {
                            item.classList.remove('active');
                            link.removeAttribute('aria-current');
                        }
                    }
                });
            }
            
            // وظيفة لتبديل القائمة
            function toggleMenu() {
                const isExpanded = mainMenu.classList.toggle('active');
                overlay.classList.toggle('active');
                menuToggle.setAttribute('aria-expanded', isExpanded);
                
                // إضافة/إزالة منع التمرير عند فتح القائمة
                document.body.style.overflow = isExpanded ? 'hidden' : '';
            }
            
            // إضافة Event Listeners
            menuToggle.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);
            
            // إغلاق القائمة عند اختيار عنصر (للشاشات الصغيرة)
            navItems.forEach(navItem => {
                navItem.addEventListener("click", function() {
                    if (window.innerWidth < 992) {
                        toggleMenu();
                    }
                });
            });
            
            // جعل القائمة متجاوبة مع حجم الشاشة
            function handleResize() {
                if (window.innerWidth >= 992) {
                    mainMenu.classList.remove('active');
                    overlay.classList.remove('active');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                }
            }
            
            window.addEventListener('resize', handleResize);
            
            // التهيئة الأولية
            setActiveNavItem();
            handleResize();
        });
    </script>
</body>
</html>
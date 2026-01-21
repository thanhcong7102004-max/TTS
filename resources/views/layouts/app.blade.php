<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Học trực tuyến') - {{ config('app.name', 'LMS PRO') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #28a745; /* Green color */
            --primary-hover: #218838;
            --secondary-color: #1c1d1f;
            --text-color: #2d2f31;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fff;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 10px 24px;
            font-weight: 600;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .dropdown-item:active {
            background-color: var(--primary-color);
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
            background-color: #fff !important;
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--secondary-color) !important;
            font-size: 22px;
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--text-color) !important;
            padding: 0.5rem 1rem !important;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 4px;
        }
        
        .btn-outline-dark {
            font-weight: 700;
            border-radius: 4px;
            padding: 10px 20px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 16px rgba(0,0,0,.1);
            border-radius: 8px;
            padding: 10px;
        }
        
        .dropdown-item {
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }

        .alert {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        main {
            flex: 1;
        }

        footer {
            background-color: var(--secondary-color);
            color: #fff;
            padding: 60px 0 30px;
            margin-top: 80px;
        }
        
        footer a {
            color: #d1d7dc;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        footer a:hover {
            color: #fff;
            text-decoration: underline;
        }
        
        .footer-heading {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 16px;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 1rem 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="fas fa-graduation-cap text-primary me-2 fs-3"></i>
                <span>{{ config('app.name', 'LMS PRO') }}</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Khám phá</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    @guest
                        <a href="{{ route('login.form') }}" class="btn btn-outline-dark me-2">Đăng nhập</a>
                        <a href="{{ route('register.form') }}" class="btn btn-primary text-white">Đăng ký</a>
                    @else
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-center me-2" style="width: 32px; height: 32px; font-size: 14px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li><h6 class="dropdown-header">Tài khoản của tôi</h6></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i class="far fa-user-circle me-2"></i>Hồ sơ cá nhân</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('profile.orders') }}"><i class="fas fa-history me-2"></i>Lịch sử học tập</a></li>
                                    
                                    @if(auth()->user()->isAdmin())
                                        <li><hr class="dropdown-divider"></li>
                                        <li><h6 class="dropdown-header">Quản trị viên</h6></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2"></i>Bảng điều khiển</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i>Quản lý người dùng</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.courses.index') }}"><i class="fas fa-book me-2"></i>Quản lý khóa học</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}"><i class="fas fa-list me-2"></i>Danh mục</a></li>
                                    @endif
                                    
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item text-danger py-2" type="submit">
                                                <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container mt-2">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-start border-4 border-danger rounded-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success') || session('status'))
                <div class="alert alert-success alert-dismissible fade show border-start border-4 border-success rounded-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-3 fs-4"></i>
                        <div>{{ session('success') ?? session('status') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <a class="navbar-brand text-white d-flex align-items-center mb-3" href="/">
                        <i class="fas fa-graduation-cap text-primary me-2"></i>LMS PRO
                    </a>
                    <p class="small opacity-75 pe-lg-4">Học mọi lúc, mọi nơi với các khóa học được thiết kế chuyên nghiệp bởi chuyên gia hàng đầu Việt Nam.</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-heading">Học tập</div>
                    <a href="#">Tất cả khóa học</a>
                    <a href="#">Lập trình Web</a>
                    <a href="#">Thiết kế đồ họa</a>
                    <a href="#">Kỹ năng mềm</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-heading">Về LMS PRO</div>
                    <a href="#">Giới thiệu</a>
                    <a href="#">Điều khoản sử dụng</a>
                    <a href="#">Chính sách bảo mật</a>
                    <a href="#">Cơ hội hợp tác</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-heading">Liên hệ</div>
                    <p class="small opacity-75 mb-2"><i class="fas fa-envelope me-2"></i> support@lmspro.vn</p>
                    <p class="small opacity-75 mb-3"><i class="fas fa-phone-alt me-2"></i> 1900 123 456</p>
                    <div class="d-flex mt-4">
                        <a href="#" class="me-3 fs-5"><i class="fab fa-facebook text-white"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-youtube text-white"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-linkedin text-white"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-4 border-secondary opacity-25">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="small mb-0 opacity-50">&copy; {{ date('Y') }} LMS PRO. Bảo lưu mọi quyền.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
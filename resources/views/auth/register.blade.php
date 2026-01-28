@extends('layouts.app')

@push('styles')
<style>
    .auth-page { min-height:70vh; display:flex; align-items:center; justify-content:center; padding:32px 12px; background: linear-gradient(180deg, #f6fff7 0%, #eefef1 100%); background-attachment: fixed; }

    .auth-page::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'><g fill='%23124727' fill-opacity='0.03'><rect width='40' height='40'/><rect x='40' y='40' width='40' height='40'/></g></svg>");
        background-repeat: repeat;
        pointer-events: none;
    }

    /* reuse login styles for register (balanced) */
    .login-card { display:flex; border-radius:12px; overflow:hidden; align-items:stretch; min-height:420px; }
    .login-left { background: linear-gradient(180deg, rgba(22,163,74,1), rgba(6,58,18,1)); color:white; padding:30px 28px; width:40%; display:flex; flex-direction:column; justify-content:center; min-height:420px; }
    .login-left .icon { font-size:34px; margin-bottom:12px; }
    .login-right { padding:28px; width:60%; background:white; display:flex; flex-direction:column; justify-content:center; min-height:420px; }
    .login-right .form-control { height:46px; border-radius:8px; }
    .login-right form { max-width:520px; }
    @media (max-width:768px){ .login-card{flex-direction:column;} .login-left, .login-right{width:100%;} .login-right form{max-width:100%;} }
    
</style>
@endpush

@section('content')
<div class="auth-page" style="position:relative;">
    <div style="max-width:920px; width:100%;">
        <div class="card login-card shadow-sm">
            <div class="login-left d-none d-md-flex flex-column justify-content-center">
                <div class="icon"><i class="fas fa-user-plus"></i></div>
                <h4 class="fw-bold">Tham gia học tập ngay</h4>
                <p class="small" style="opacity:0.95">Bắt đầu hành trình chinh phục kiến thức mới với cộng đồng học tập lớn nhất.</p>
                <ul class="small" style="margin-top:12px; padding-left:18px;">
                    <li>10,000+ Khóa học</li>
                    <li>Giảng viên uy tín</li>
                    <li>Chứng chỉ trọn đời</li>
                </ul>
            </div>
            <div class="login-right">
                <h3 class="fw-bold mb-4">Đăng ký thành viên</h3>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Họ và Tên</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Họ và tên của bạn" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="email@example.com" required>
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Xác nhận</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="mb-3 small text-muted">Bằng cách đăng ký, bạn đồng ý với Điều khoản & Chính sách của chúng tôi.</div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">ĐĂNG KÝ NGAY</button>
                </form>

                <div class="text-center mt-3 small">Đã có tài khoản? <a href="{{ route('login.form') }}" class="fw-bold text-decoration-none text-primary">Đăng nhập</a></div>
            </div>
        </div>
    </div>
</div>
@endsection

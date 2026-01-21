@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-flex bg-primary align-items-center justify-content-center p-4">
                    <div class="text-white text-center">
                        <i class="fas fa-user-plus fs-1 mb-3"></i>
                        <h4 class="fw-bold">Gia nhập cộng đồng!</h4>
                        <p class="small opacity-75">Bắt đầu hành trình chinh phục kiến thức mới ngay hôm nay.</p>
                        <hr class="bg-white my-4">
                        <ul class="list-unstyled text-start small">
                            <li class="mb-2"><i class="fas fa-check me-2"></i> Tiếp cận 10,000+ khóa học</li>
                            <li class="mb-2"><i class="fas fa-check me-2"></i> Giảng viên hàng đầu</li>
                            <li><i class="fas fa-check me-2"></i> Học mọi lúc mọi nơi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="fw-bold mb-4">Đăng ký tài khoản</h3>
                        
                        <form method="POST" action="">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Họ và Tên</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-light @error('name') is-invalid @enderror" placeholder="Nguyễn Văn A" required>
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-light @error('email') is-invalid @enderror" placeholder="email@example.com" required>
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Mật khẩu</label>
                                    <input type="password" name="password" class="form-control bg-light @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Xác nhận</label>
                                    <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <p class="small text-muted">Bằng cách đăng ký, bạn đồng ý với <a href="#" class="text-decoration-none">Điều khoản dịch vụ</a> và <a href="#" class="text-decoration-none">Chính sách bảo mật</a> của chúng tôi.</p>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold text-white">Đăng ký ngay</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0 small">Đã có tài khoản? <a href="{{ route('login.form') }}" class="fw-bold text-decoration-none">Đăng nhập</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

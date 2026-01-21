@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-4">
                    <i class="fas fa-graduation-cap text-primary fs-1 mb-3"></i>
                    <h3 class="fw-bold">Chào mừng trở lại!</h3>
                    <p class="text-muted small">Đăng nhập để tiếp tục hành trình học tập của bạn</p>
                </div>
                
                <form method="POST" action="">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên đăng nhập</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="far fa-user text-muted"></i></span>
                            <input type="text" name="name" value="{{ old('name', 'admin') }}" class="form-control bg-light border-start-0 @error('name') is-invalid @enderror" placeholder="Nhập tên đăng nhập" required>
                        </div>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-bold">Mật khẩu</label>
                            <a href="#" class="small text-decoration-none">Quên mật khẩu?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" value="1234" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        </div>
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-4 form-check d-flex justify-content-between align-items-center">
                        <div>
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Duy trì đăng nhập</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold text-white">Đăng nhập</button>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0 small">Hoặc đăng nhập với</p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-4"><i class="fab fa-google text-danger me-2"></i>Google</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-4"><i class="fab fa-facebook text-primary me-2"></i>Facebook</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light border-0 py-3 text-center">
                <p class="mb-0 small">Chưa có tài khoản? <a href="{{ route('register.form') }}" class="fw-bold text-decoration-none">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="h3 mb-4 fw-bold">Thanh Toán</h1>

            @if($courses->isEmpty())
                <div class="card shadow-sm border-0 text-center py-5">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-shopping-cart fa-3x text-muted"></i>
                        </div>
                        <h4 class="text-muted">Giỏ hàng của bạn đang trống</h4>
                        <p class="text-secondary">Hãy chọn cho mình một khóa học để bắt đầu học nhé!</p>
                        <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 mt-2">Xem khóa học</a>
                    </div>
                </div>
            @else
                <!-- Course List -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Chi tiết đơn hàng ({{ count($courses) }} khóa học)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Khóa học</th>
                                        <th class="text-end pe-4">Giá</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    @foreach($courses as $course)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $course->thumbnail ? asset('storage/'.$course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                                                         class="rounded me-3" width="80" height="45" alt="{{ $course->title }}"
                                                         style="object-fit: cover; aspect-ratio: 16/9;"
                                                         onerror="this.src='https://placehold.co/80x45?text=Course'">
                                                    <div>
                                                        <div class="fw-bold">{{ $course->title }}</div>
                                                        <small class="text-muted">{{ $course->category->name ?? 'Category' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end pe-4 fw-bold text-primary">
                                                {{ number_format($course->sale_price ?? $course->price, 0, ',', '.') }}đ
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Phương thức thanh toán</h5>
                    </div>
                    <div class="card-body">
                        <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}">
                            @csrf
                            <div class="form-check card-radio mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay-cod" value="cod" checked>
                                <label class="form-check-label ms-2 w-100" for="pay-cod">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <span class="fw-bold">Thanh toán khi nhận (COD)</span>
                                            <p class="text-muted small mb-0">Nhân viên sẽ liên hệ để xác nhận đơn hàng.</p>
                                        </div>
                                        <i class="fas fa-money-bill-wave text-success fs-4"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check card-radio p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay-fake" value="fake">
                                <label class="form-check-label ms-2 w-100" for="pay-fake">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <span class="fw-bold">Thanh Toán Trực Tuyến (Giả lập)</span>
                                            <p class="text-muted small mb-0">Hệ thống sẽ tự động kích hoạt khóa học ngay sau khi đặt hàng.</p>
                                        </div>
                                        <i class="fas fa-credit-card text-primary fs-4"></i>
                                    </div>
                                </label>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        @if(!$courses->isEmpty())
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="card shadow-sm border-0">
                    <div class="card-body py-4">
                        <h5 class="fw-bold mb-4">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Giá gốc:</span>
                            <span>{{ number_format($courses->sum('price'), 0, ',', '.') }}đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-danger">
                            <span class="text-muted">Giảm giá:</span>
                            <span>-{{ number_format($courses->sum('price') - $total, 0, ',', '.') }}đ</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="h5 fw-bold mb-0">Tổng cộng:</span>
                            <span class="h4 fw-bold text-primary mb-0">{{ number_format($total, 0, ',', '.') }}đ</span>
                        </div>
                        
                        <div class="mb-3 small text-muted">
                            Bằng cách nhấn vào nút bên dưới, bạn đồng ý với các <a href="#" class="text-decoration-none">Điều khoản dịch vụ</a> và <a href="#" class="text-decoration-none">Chính sách bảo mật</a> của chúng tôi.
                        </div>

                        <button type="submit" form="checkout-form" class="btn btn-primary btn-lg w-100 fw-bold py-3 shadow-sm">
                            <i class="fas fa-lock me-2"></i>Hoàn tất đặt hàng
                        </button>

                        <div class="mt-4 text-center">
                            <div class="small fw-semibold text-uppercase text-muted mb-2">Cam kết của chúng tôi</div>
                            <div class="d-flex justify-content-center gap-3">
                                <div class="text-center" style="width: 70px;">
                                    <i class="fas fa-undo text-secondary mb-1"></i>
                                    <div style="font-size: 10px;">Hoàn tiền trong 30 ngày</div>
                                </div>
                                <div class="text-center" style="width: 70px;">
                                    <i class="fas fa-shield-alt text-secondary mb-1"></i>
                                    <div style="font-size: 10px;">Bảo mật thông tin</div>
                                </div>
                                <div class="text-center" style="width: 70px;">
                                    <i class="fas fa-infinity text-secondary mb-1"></i>
                                    <div style="font-size: 10px;">Truy cập trọn đời</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .card-radio {
        transition: all 0.2s ease-in-out;
        cursor: pointer;
    }
    .card-radio:hover {
        border-color: #0d6efd !important;
        background-color: #f8f9fa;
    }
    .form-check-input:checked + .form-check-label {
        color: #0d6efd;
    }
    .form-check-input:checked ~ .form-check-label p {
        color: #6c757d !important;
    }
    .form-check-input:checked {
        border-color: #0d6efd;
        background-color: #0d6efd;
    }
</style>
@endsection

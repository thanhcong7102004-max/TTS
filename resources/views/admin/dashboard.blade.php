@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f5f5f5; min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3">Bảng Điều Khiển Admin</h1>
            <p class="text-muted">Chào mừng trở lại, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Tổng Người Dùng</h6>
                            <h2 class="mb-0">{{ $totalUsers }}</h2>
                        </div>
                        <div style="font-size: 2rem; color: #007bff; opacity: 0.3;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-success h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Tổng Khóa Học</h6>
                            <h2 class="mb-0">{{ $totalCourses }}</h2>
                        </div>
                        <div style="font-size: 2rem; color: #28a745; opacity: 0.3;">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-info h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Tổng Đơn Hàng</h6>
                            <h2 class="mb-0">{{ $totalOrders }}</h2>
                        </div>
                        <div style="font-size: 2rem; color: #17a2b8; opacity: 0.3;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-warning h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Doanh Thu</h6>
                            <h2 class="mb-0">{{ number_format($totalRevenue, 0, ',', '.') }} VNĐ</h2>
                        </div>
                        <div style="font-size: 2rem; color: #ffc107; opacity: 0.3;">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Đơn Hàng Gần Đây</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã ĐH</th>
                                <th>Khách Hàng</th>
                                <th>Số Lượng</th>
                                <th>Tổng Tiền</th>
                                <th>Trạng Thái</th>
                                <th>Ngày Đặt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->items->count() }}</td>
                                    <td>{{ number_format($order->total_price, 0, ',', '.') }} VNĐ</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ $order->status === 'completed' ? 'Hoàn thành' : ($order->status === 'pending' ? 'Chờ xử lý' : 'Đã hủy') }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Chưa có đơn hàng nào</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Courses -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Khóa Học Phổ Biến</h5>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($topCourses as $course)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">{{ Str::limit($course->title, 25) }}</h6>
                                <small class="text-muted">Giảng viên: {{ $course->instructor->name }}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $course->students_count }} HV</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Chưa có dữ liệu</li>
                    @endforelse
                </ul>
                <div class="card-footer bg-white text-center">
                    <a href="{{ route('admin.courses.index') }}" class="small fw-bold text-decoration-none">Quản lý khóa học</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Links -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Quick Actions</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-folder"></i> Manage Categories
                        </a>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-book"></i> Manage Courses
                        </a>
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 0.25rem solid #007bff; }
.border-left-success { border-left: 0.25rem solid #28a745; }
.border-left-info { border-left: 0.25rem solid #17a2b8; }
.border-left-warning { border-left: 0.25rem solid #ffc107; }
</style>
@endsection

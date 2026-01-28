@extends('layouts.app')

@section('content')
<div class="container py-5">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-content" type="button" role="tab">Thông Tin Cá Nhân</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses-content" type="button" role="tab">Khóa Học Đã Mua</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders-content" type="button" role="tab">Lịch Sử Đơn Hàng</button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Profile Info Tab -->
        <div class="tab-pane fade show active" id="profile-content" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Cập Nhật Hồ Sơ</h5>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">Họ và Tên</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mật Khẩu Mới (để trống để giữ nguyên)</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Xác Nhận Mật Khẩu</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                                </div>
                                <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Thông Tin Tài Khoản</h5>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Vai Trò:</strong> <span class="badge bg-info">
                                @if($user->isAdmin()) Quản Trị Viên
                                @elseif($user->isInstructor()) Giáo Viên
                                @else Học Sinh
                                @endif
                            </span></p>
                            <p><strong>Trạng Thái:</strong> <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">{{ $user->status === 'active' ? 'Hoạt Động' : 'Bị Khóa' }}</span></p>
                            <p><strong>Thành Viên Từ:</strong> {{ $user->created_at->format('d/m/Y') }}</p>
                            <p><strong>Khóa Học Đã Mua:</strong> {{ $user->courses()->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchased Courses Tab -->
        <div class="tab-pane fade" id="courses-content" role="tabpanel">
            <div class="row">
                @forelse($courses as $course)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                                 class="card-img-top" alt="{{ $course->title }}" 
                                 style="height: 180px; object-fit: cover;"
                                 onerror="this.src='https://placehold.co/600x400?text=Course'">
                            <div class="card-body">
                                <h5 class="card-title">{{ $course->title }}</h5>
                                <p class="text-muted">bởi {{ $course->instructor->name }}</p>
                                <p class="card-text">{{ Str::limit($course->short_description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ $course->lessons()->count() }} bài học</small>
                                    <a href="{{ route('learn.show', ['course' => $course->slug]) }}" class="btn btn-sm btn-primary">Học Tiếp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Bạn chưa mua khóa học nào. <a href="{{ route('home') }}">Duyệt khóa học</a></div>
                    </div>
                @endforelse
            </div>
            @if($courses->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>

        <!-- Order History Tab -->
        <div class="tab-pane fade" id="orders-content" role="tabpanel">
            <a href="{{ route('profile.orders') }}" class="btn btn-primary mb-3">Xem Toàn Bộ Lịch Sử</a>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Mã Đơn Hàng</th>
                            <th>Ngày</th>
                            <th>Khóa Học</th>
                            <th>Tổng Tiền</th>
                            <th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->orders()->latest()->limit(5)->get() as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $order->items()->count() }} khóa học</td>
                                <td>{{ (int) $order->total_price }} VND</td>
                                <td>
                                    @switch($order->status)
                                        @case('awaiting')
                                            <span class="badge bg-secondary">Chờ xác nhận</span>
                                            @break
                                        @case('pending')
                                            <span class="badge bg-warning">Chờ xử lý</span>
                                            @break
                                        @case('shipping')
                                            <span class="badge bg-info">Đang giao hàng</span>
                                            @break
                                        @case('delivered')
                                        @case('completed')
                                            <span class="badge bg-success">Hoàn Tất</span>
                                            @break
                                        @case('cancelled')
                                        @default
                                            <span class="badge bg-danger">Hủy</span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Không tìm thấy đơn hàng nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

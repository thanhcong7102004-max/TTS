@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Quản Lý Khóa Học</h1>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Thêm Khóa Học Mới
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th style="width: 300px;">Khóa học</th>
                        <th>Giảng viên</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                                         class="rounded me-2" width="60" height="35" style="object-fit: cover;" alt="">
                                    <div class="text-truncate" style="max-width: 220px;">
                                        <div class="fw-bold">{{ $course->title }}</div>
                                        <small class="text-muted">{{ $course->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ optional($course->instructor)->name }}</td>
                            <td>{{ optional($course->category)->name }}</td>
                            <td>
                                @if($course->sale_price)
                                    <div class="fw-bold text-danger">{{ number_format($course->sale_price, 0, ',', '.') }} đ</div>
                                    <small class="text-decoration-line-through text-muted">{{ number_format($course->price, 0, ',', '.') }} đ</small>
                                @else
                                    <div class="fw-bold">{{ number_format($course->price, 0, ',', '.') }} đ</div>
                                @endif
                            </td>
                            <td>
                                @if($course->status === 'published')
                                    <span class="badge bg-success">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Bản nháp</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.courses.lessons.index', $course) }}" class="btn btn-sm btn-info text-white" title="Quản lý bài học">
                                        <i class="fas fa-list-ol"></i>
                                    </a>
                                    <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.courses.toggleStatus', $course) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="{{ $course->status === 'published' ? 'Gỡ xuống' : 'Xuất bản' }}">
                                            <i class="fas fa-{{ $course->status === 'published' ? 'eye-slash' : 'eye' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa khóa học này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white text-center">
            {{ $courses->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection

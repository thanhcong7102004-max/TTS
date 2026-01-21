@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Quản lý khóa học</a></li>
                    <li class="breadcrumb-item active">{{ $course->title }}</li>
                </ol>
            </nav>
            <h3 class="h4 mb-0">Danh sách bài học</h3>
        </div>
        <a href="{{ route('admin.courses.lessons.create', $course) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm bài học mới
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="80" class="ps-4">STT</th>
                        <th>Tiêu đề bài học</th>
                        <th>Video</th>
                        <th width="150">Thứ tự</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                        <tr>
                            <td class="ps-4">{{ $lesson->position }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $lesson->title }}</div>
                                @if($lesson->is_free)
                                    <span class="badge bg-success-subtle text-success">Miễn phí</span>
                                @endif
                            </td>
                            <td>
                                @if($lesson->video_path)
                                    <a href="{{ str_starts_with($lesson->video_path, 'http') ? $lesson->video_path : asset('storage/' . $lesson->video_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-play-circle"></i> Xem video
                                    </a>
                                @else
                                    <span class="text-muted small italic">Chưa có video</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm shadow-sm">
                                    <form action="{{ route('admin.courses.lessons.moveUp', [$course, $lesson]) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-white border" {{ $loop->first ? 'disabled' : '' }}>
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.courses.lessons.moveDown', [$course, $lesson]) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-white border" {{ $loop->last ? 'disabled' : '' }}>
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-light border text-primary me-1" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài học này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light border text-danger" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Chưa có bài học nào cho khóa học này.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

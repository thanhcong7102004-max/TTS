@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0 h5">Chỉnh Sửa Bài Học</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.courses.lessons.update', [$course, $lesson]) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Tiêu đề bài học <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $lesson->title) }}" class="form-control @error('title') is-invalid @enderror" required autofocus>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Video bài học</label>
                            @if($lesson->video_path)
                                <div class="mb-3">
                                    <p class="small text-muted mb-1">Video hiện tại:</p>
                                    @if(str_contains($lesson->video_path, 'http'))
                                        <div class="p-2 border rounded bg-light small">
                                            <i class="fab fa-youtube text-danger me-2"></i> {{ $lesson->video_path }}
                                        </div>
                                    @else
                                        <video width="320" height="180" controls class="rounded border">
                                            <source src="{{ asset('storage/' . $lesson->video_path) }}" type="video/mp4">
                                            Trình duyệt của bạn không hỗ trợ video tag.
                                        </video>
                                    @endif
                                </div>
                            @endif

                            <ul class="nav nav-pills mb-3 small" id="videoTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active py-1" id="upload-tab" data-bs-toggle="pill" data-bs-target="#upload" type="button" role="tab">Upload Video Mới</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1" id="url-tab" data-bs-toggle="pill" data-bs-target="#url" type="button" role="tab">Link YouTube mới</button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="videoTabContent">
                                <div class="tab-pane fade show active" id="upload" role="tabpanel">
                                    <input type="file" name="video" class="form-control @error('video') is-invalid @enderror">
                                </div>
                                <div class="tab-pane fade" id="url" role="tabpanel">
                                    <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=..." value="{{ str_contains($lesson->video_path, 'http') ? $lesson->video_path : '' }}">
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">Để trống nếu không muốn thay đổi video.</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_free" value="1" id="isFree" {{ old('is_free', $lesson->is_free) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isFree">Cho phép học thử miễn phí</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nội dung / Ghi chú bài học</label>
                            <textarea name="content" class="form-control" rows="5">{{ old('content', $lesson->content) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.courses.lessons.index', $course) }}" class="btn btn-light border">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

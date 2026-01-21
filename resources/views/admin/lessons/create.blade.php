@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0 h5">Thêm Bài Học Mới</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.courses.lessons.store', $course) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Tiêu đề bài học <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required autofocus>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Video bài học <span class="text-danger">*</span></label>
                            
                            <ul class="nav nav-pills mb-3 small" id="videoTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active py-1" id="upload-tab" data-bs-toggle="pill" data-bs-target="#upload" type="button" role="tab">Upload Video</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1" id="url-tab" data-bs-toggle="pill" data-bs-target="#url" type="button" role="tab">Dán link YouTube</button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="videoTabContent">
                                <div class="tab-pane fade show active" id="upload" role="tabpanel">
                                    <input type="file" name="video" class="form-control @error('video') is-invalid @enderror">
                                    <small class="text-muted">Định dạng hỗ trợ: mp4, mkv (Max 500MB)</small>
                                </div>
                                <div class="tab-pane fade" id="url" role="tabpanel">
                                    <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=...">
                                    <small class="text-muted">Nhập đường dẫn đầy đủ từ YouTube</small>
                                </div>
                            </div>
                            
                            @if($errors->has('video') || $errors->has('video_url'))
                                <div class="text-danger small mt-1">Vui lòng cung cấp file video hoặc đường dẫn YouTube.</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_free" value="1" id="isFree" {{ old('is_free') ? 'checked' : '' }}>
                                <label class="form-check-label" for="isFree">Cho phép học thử miễn phí</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nội dung / Ghi chú bài học</label>
                            <textarea name="content" class="form-control" rows="5">{{ old('content') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.courses.lessons.index', $course) }}" class="btn btn-light border">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary">Thêm bài học</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

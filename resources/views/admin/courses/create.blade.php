@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0 h5">Thêm Khóa Học Mới</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Tên khóa học <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Slug sẽ được tự động tạo dựa trên tên khóa học.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Giảng viên <span class="text-danger">*</span></label>
                                <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn giảng viên --</option>
                                    @foreach($instructors as $instr)
                                        <option value="{{ $instr->id }}" {{ old('instructor_id') == $instr->id ? 'selected' : '' }}>{{ $instr->name }}</option>
                                    @endforeach
                                </select>
                                @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Giá gốc (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="price" value="{{ old('price', 0) }}" class="form-control @error('price') is-invalid @enderror" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Giá khuyến mãi (VNĐ)</label>
                                <input type="number" name="sale_price" value="{{ old('sale_price') }}" class="form-control @error('sale_price') is-invalid @enderror">
                                @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                                <select name="status" class="form-select">
                                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Bản nháp (Draft)</option>
                                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Xuất bản (Published)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ảnh bìa (Thumbnail)</label>
                            <input type="file" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror">
                            @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mô tả ngắn</label>
                            <textarea name="short_description" class="form-control" rows="3">{{ old('short_description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nội dung chi tiết</label>
                            <textarea name="content" class="form-control" rows="6">{{ old('content') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.courses.index') }}" class="btn btn-light border">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary">Thêm khóa học</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@push('styles')
<style>
    .course-header {
        background-color: #1c1d1f;
        color: #fff;
        padding: 40px 0;
        margin-top: -24px; /* Offset the main py-4 */
    }
    .breadcrumb-item a {
        color: #fff;
        text-decoration: none;
        opacity: 0.8;
    }
    .breadcrumb-item.active {
        color: #fff;
    }
    .badge-category {
        background-color: #cec0fc;
        color: #1c1d1f;
        font-weight: 700;
        text-decoration: none;
    }
    .instructor-link {
        color: #cec0fc;
        text-decoration: underline;
    }
    .sticky-card {
        position: sticky;
        top: 100px;
        z-index: 100;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        border: 1px solid #d1d7dc;
        border-radius: 0;
    }
    .lesson-item {
        padding: 12px 15px;
        border-bottom: 1px solid #d1d7dc;
        display: flex;
        align-items: center;
    }
    .lesson-item:last-child {
        border-bottom: none;
    }
    .lesson-icon {
        width: 30px;
        color: #6a6f73;
    }
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating-input input:checked ~ label i,
    .rating-input label:hover ~ label i,
    .rating-input label:hover i {
        font-weight: 900 !important;
    }
</style>
@endpush

@section('content')
</div> <!-- Close the default container opened in app.blade.php because we want a full width header -->
<div class="course-header mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-3">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                        <li class="breadcrumb-item active">{{ optional($course->category)->name }}</li>
                    </ol>
                </nav>
                
                <h1 class="fw-bold mb-3">{{ $course->title }}</h1>
                <p class="lead mb-4">{{ $course->short_description }}</p>
                
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-star me-1"></i> {{ $course->averageRating() }} ({{ $course->reviews->count() }} đánh giá)
                    </span>
                    <span class="small">{{ $course->students->count() + rand(500, 1000) }} học viên đã tham gia</span>
                </div>
                
                <p class="small mb-0">Giảng viên: <a href="#" class="instructor-link fw-bold">{{ optional($course->instructor)->name }}</a></p>
                <div class="mt-2 small opacity-75">
                    <span class="me-3"><i class="fas fa-exclamation-circle me-1"></i> Cập nhật lần cuối 04/2026</span>
                    <span><i class="fas fa-globe me-1"></i> Tiếng Việt</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="p-4 border mb-5" style="border-radius: 8px;">
                <h4 class="fw-bold mb-3">Nội dung khóa học</h4>
                <div class="d-flex justify-content-between mb-3 small text-muted">
                    <span>{{ $course->lessons->count() }} bài học</span>
                    <span>Thời lượng: 12 giờ 30 phút</span>
                </div>
                
                <div class="border rounded">
                    @forelse($course->lessons as $lesson)
                        <div class="lesson-item">
                            <div class="lesson-icon"><i class="fas fa-play-circle"></i></div>
                            <div class="flex-grow-1">
                                <span class="small me-2">{{ $lesson->position }}.</span>
                                <span>{{ $lesson->title }}</span>
                                @if($lesson->is_free)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-2 fw-normal" style="font-size: 10px;">Học thử</span>
                                @endif
                            </div>
                            <div class="small text-muted">10:00</div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">Chưa có bài học nào được tải lên.</div>
                    @endforelse
                </div>
            </div>
            
            <div class="mb-5">
                <h4 class="fw-bold mb-3">Mô tả khóa học</h4>
                <div class="opacity-75">
                    {!! nl2br(e($course->description)) !!}
                    @if(empty($course->description))
                        <p>Khóa học này sẽ cung cấp cho bạn những kiến thức chi tiết và bài bản để làm chủ chủ đề này từ cấp độ cơ bản đến nâng cao.</p>
                    @endif
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mb-5">
                <h4 class="fw-bold mb-4">Đánh giá từ học viên</h4>
                
                @auth
                    @if(auth()->user()->hasPurchased($course) && !$course->reviews()->where('user_id', auth()->id())->exists())
                        <div class="card border-0 bg-light mb-4 shadow-sm">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3">Viết đánh giá của bạn</h6>
                                <form action="{{ route('reviews.store', $course) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Số sao đánh giá</label>
                                        <div class="rating-input">
                                            @foreach(range(5, 1) as $i)
                                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ $i == 5 ? 'checked' : '' }} class="d-none">
                                                <label for="star{{ $i }}" class="fs-4 text-warning" style="cursor: pointer;"><i class="far fa-star"></i></label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="comment" class="form-control" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về khóa học này..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm px-4">Gửi đánh giá</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth

                <div class="review-list">
                    @forelse($course->reviews()->with('user')->latest()->get() as $review)
                        <div class="d-flex mb-4 border-bottom pb-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; flex-shrink: 0;">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold mb-1">{{ $review->user->name }}</div>
                                <div class="text-warning small mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas{{ $i <= $review->rating ? ' fa-star' : '-star opacity-25' }}"></i>
                                    @endfor
                                    <span class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-secondary small mb-0">{{ $review->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted italic small">Chưa có đánh giá nào cho khóa học này.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-card border-0 shadow-lg">
                <div class="position-relative">
                    <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                         class="card-img-top rounded-top" alt="{{ $course->title }}"
                         style="height: 220px; object-fit: cover;"
                         onerror="this.src='https://placehold.co/600x400?text=Course+Preview'">
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <i class="fas fa-play-circle fa-4x text-white opacity-75"></i>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="mb-3">
                        @if($course->price == 0)
                            <span class="fs-2 fw-bold text-success">Miễn phí</span>
                        @elseif($course->sale_price)
                            <span class="fs-2 fw-bold">{{ number_format($course->sale_price, 0) }}₫</span>
                            <span class="text-muted text-decoration-line-through ms-2">{{ number_format($course->price, 0) }}₫</span>
                        @else
                            <span class="fs-2 fw-bold">{{ number_format($course->price, 0) }}₫</span>
                        @endif
                    </div>
                    
                    @auth
                        @php $isEnrolled = auth()->user()->hasPurchased($course); @endphp
                        
                        @if(auth()->user()->isAdmin() || auth()->user()->id === $course->instructor_id || $isEnrolled)
                            <a href="{{ route('learn.show', $course->slug) }}" class="btn btn-outline-dark w-100 py-2 fw-bold mb-3">Bắt đầu học ngay</a>
                        @else
                            <form action="{{ route('cart.add', $course) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3">
                                    {{ $course->price == 0 ? 'Đăng ký học ngay' : 'Mua khóa học ngay' }}
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login.form') }}" class="btn btn-primary w-100 py-3 fw-bold mb-3">Đăng ký ngay</a>
                    @endauth
                    
                    <p class="text-center small text-muted">Đảm bảo hoàn tiền trong 30 ngày</p>
                    
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Khóa học này bao gồm:</h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2"><i class="fas fa-video me-2 w-20"></i> Truy cập trọn đời</li>
                            <li class="mb-2"><i class="fas fa-mobile-alt me-2 w-20"></i> Học trên điện thoại/máy tính</li>
                            <li class="mb-2"><i class="fas fa-file-download me-2 w-20"></i> Tài liệu hướng dẫn đi kèm</li>
                            <li><i class="fas fa-certificate me-2 w-20"></i> Chứng chỉ hoàn thành</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

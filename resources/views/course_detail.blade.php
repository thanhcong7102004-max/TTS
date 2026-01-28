@extends('layouts.app')

@push('styles')
<style>
    .course-header-section {
        background-color: var(--secondary-color);
        color: #fff;
        padding: 40px 0;
        margin-bottom: 40px;
        position: relative;
    }
    
    .course-header-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 100%;
        background: radial-gradient(circle at center, rgba(79, 70, 229, 0.1) 0%, transparent 70%);
    }

    .breadcrumb-item a {
        color: #9ca3af;
        text-decoration: none;
        transition: color 0.2s;
        font-weight: 500;
        font-size: 13px;
    }
    
    .breadcrumb-item a:hover {
        color: var(--white);
    }

    .breadcrumb-item.active {
        color: var(--white);
        font-weight: 500;
        font-size: 13px;
    }

    .course-title-main {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 16px;
        letter-spacing: -0.5px;
    }

    .sticky-course-card {
        position: sticky;
        top: 90px;
        z-index: 10;
        background: var(--white);
        border: 1px solid var(--border-color);
        overflow: hidden;
        max-width: 300px;
        margin-left: auto;
    }

    .lesson-item {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        transition: background 0.2s;
        cursor: pointer;
    }
    
    .lesson-item:hover {
        background: #f8fafc;
    }

    .lesson-icon {
        width: 32px;
        color: var(--primary-color);
        font-size: 16px;
    }

    .review-avatar {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 16px;
        font-size: 14px;
    }

    .rating-stars {
        color: #fbbf24;
        font-size: 12px;
    }

    .course-meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #9ca3af;
        font-size: 12px;
        font-weight: 500;
    }

    .section-headline {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
        color: var(--secondary-color);
    }
</style>
@endpush

@section('content')
<div class="course-header-section fade-in">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                        <li class="breadcrumb-item active">{{ optional($course->category)->name ?? 'Khóa học' }}</li>
                    </ol>
                </nav>
                
                <h1 class="course-title-main">{{ $course->title }}</h1>
                <p class="mb-4 text-muted" style="max-width: 700px; color: #9ca3af !important; font-size: 15px;">{{ $course->short_description ?? 'Khám phá kiến thức chuyên sâu và thực tiễn qua khóa học chất lượng cao này.' }}</p>
                
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <div class="course-meta-badge">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-white">4.{{ rand(5, 9) }}</span>
                    </div>
                    <div class="course-meta-badge">
                        <i class="fas fa-users"></i>
                        <span class="text-white">{{ $course->students->count() + rand(500, 1000) }} Học viên</span>
                    </div>
                    <div class="course-meta-badge">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="text-white">04/2026</span>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <div class="user-avatar" style="width: 40px; height: 40px; font-size: 16px;">
                        {{ strtoupper(substr(optional($course->instructor)->name ?? 'G', 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-muted" style="font-size: 11px; text-transform: uppercase; font-weight: 700;">Giảng viên</div>
                        <div class="fw-bold text-white small">{{ optional($course->instructor)->name ?? 'Chuyên gia' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-md-7 col-lg-8">
            <div class="mb-5">
                <h4 class="section-headline">Nội dung khóa học</h4>
                <div class="d-flex justify-content-between mb-2 small text-muted">
                    <span>{{ $course->lessons->count() }} bài học</span>
                </div>
                
                <div class="border">
                    @forelse($course->lessons as $lesson)
                        <div class="lesson-item">
                            <i class="fas fa-play-circle lesson-icon"></i>
                            <div class="flex-grow-1">
                                <span class="small fw-600 text-secondary">{{ $lesson->position }}. {{ $lesson->title }}</span>
                                @if($lesson->is_free)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-2 fw-normal" style="font-size: 9px;">Học thử</span>
                                @endif
                            </div>
                            <div class="text-muted" style="font-size: 11px;">10:00</div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted border-top small">Chưa có bài học nào.</div>
                    @endforelse
                </div>
            </div>
            
            <div class="mb-5">
                <h4 class="section-headline">Mô tả khóa học</h4>
                <div class="text-muted small" style="line-height: 1.6;">
                    {!! nl2br(e($course->description)) !!}
                    @if(empty($course->description))
                        <p>Khóa học này sẽ cung cấp cho bạn những kiến thức chi tiết và bài bản để làm chủ chủ đề này từ cấp độ cơ bản đến nâng cao.</p>
                    @endif
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mb-5 pt-4 border-top">
                <h4 class="section-headline">Đánh giá</h4>
                
                @auth
                    @if(auth()->user()->hasPurchased($course) && !$course->reviews()->where('user_id', auth()->id())->exists())
                        <div class="card p-4 border mb-4">
                            <h6 class="fw-bold mb-3 small">Viết nhận xét</h6>
                            <form action="{{ route('reviews.store', $course) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <textarea name="comment" class="form-control small" rows="3" placeholder="Nhận xét của bạn..."></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <input type="radio" class="btn-check" name="rating" id="rating{{$i}}" value="{{$i}}" {{$i == 5 ? 'checked' : ''}}>
                                            <label class="btn btn-sm btn-outline-secondary" for="rating{{$i}}">{{$i}}</label>
                                        @endfor
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm px-4">GỬI</button>
                                </div>
                            </form>
                        </div>
                    @endif
                @endauth

                <div class="review-list">
                    @forelse($course->reviews()->with('user')->latest()->get() as $review)
                        <div class="d-flex mb-4 pb-4 border-bottom">
                            <div class="review-avatar">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="fw-bold m-0 small">{{ $review->user->name }}</h6>
                                    <span class="text-muted" style="font-size: 10px;">{{ $review->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="rating-stars mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas{{ $i <= $review->rating ? ' fa-star' : '-star opacity-20' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-muted small m-0">{{ $review->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Chưa có đánh giá nào.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-5 col-lg-4">
            <div class="card sticky-course-card border">
                <div class="position-relative">
                    <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                         class="w-100" alt="{{ $course->title }}"
                         style="height: 180px; object-fit: cover;"
                         onerror="this.src='https://placehold.co/600x450/f1f5f9/64748b?text=Preview'">
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.9); display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 18px;">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="mb-4 text-center">
                        @if($course->price == 0)
                            <h3 class="fw-bold text-success m-0">MIỄN PHÍ</h3>
                        @else
                            @if($course->sale_price)
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <h3 class="fw-bold m-0">{{ (int) $course->sale_price }} VND</h3>
                                    <span class="text-muted text-decoration-line-through small">{{ (int) $course->price }} VND</span>
                                </div>
                            @else
                                <h3 class="fw-bold m-0">{{ (int) $course->price }} VND</h3>
                            @endif
                        @endif
                    </div>
                    
                    @php $isEnrolled = Auth::check() && Auth::user()->hasPurchased($course); @endphp
                    @if($isEnrolled)
                        <a href="{{ route('learn.show', $course->slug) }}" class="btn btn-primary w-100 py-2 fw-bold mb-3">VÀO HỌC NGAY</a>
                    @else
                        <form action="{{ route('cart.add', $course) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-3">
                                MUA NGAY
                            </button>
                        </form>
                    @endif
                    
                    <div class="text-center text-muted x-small mb-4" style="font-size: 11px;">Đảm bảo hoàn tiền trong 30 ngày</div>
                    
                    <div class="pt-3 border-top">
                        <h6 class="fw-bold mb-3 text-uppercase x-small letter-spacing-1">Bao gồm:</h6>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 x-small text-muted" style="font-size: 12px;">
                                <i class="fas fa-video text-primary"></i> 12.5 giờ video bài giảng
                            </div>
                            <div class="d-flex align-items-center gap-2 x-small text-muted" style="font-size: 12px;">
                                <i class="fas fa-infinity text-primary"></i> Truy cập trọn đời
                            </div>
                            <div class="d-flex align-items-center gap-2 x-small text-muted" style="font-size: 12px;">
                                <i class="fas fa-certificate text-primary"></i> Chứng chỉ hoàn thành
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

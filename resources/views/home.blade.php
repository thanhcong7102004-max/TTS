@extends('layouts.app')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #f8f9fb 0%, #e3e8f0 100%);
        padding: 80px 0;
        margin-bottom: 60px;
        border-radius: 20px;
    }
    .hero-title {
        font-weight: 800;
        font-size: 3rem;
        color: #1c1d1f;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }
    .hero-subtitle {
        font-size: 1.25rem;
        color: #6a6f73;
        margin-bottom: 40px;
    }
    .search-box {
        background: #fff;
        padding: 5px;
        border-radius: 50px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        max-width: 600px;
    }
    .search-box input {
        border: none;
        padding: 12px 25px;
        border-radius: 50px;
        font-size: 16px;
    }
    .search-box input:focus {
        box-shadow: none;
    }
    .search-box button {
        border-radius: 50px;
        padding: 10px 30px;
    }
    .category-card {
        background: #fff;
        border: 1px solid #d1d7dc;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        transition: all 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        color: #1c1d1f;
    }
    .category-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    .category-icon {
        font-size: 2rem;
        margin-bottom: 15px;
        color: var(--primary-color);
    }
    .section-title {
        font-weight: 700;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 10px;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--primary-color);
    }
    .course-card {
        border: 1px solid #d1d7dc;
        border-radius: 0;
        transition: all 0.3s;
        height: 100%;
    }
    .course-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .course-thumb {
        height: 160px;
        object-fit: cover;
    }
    .course-title {
        font-weight: 700;
        font-size: 1rem;
        line-height: 1.4;
        margin-bottom: 8px;
        height: 2.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .course-instructor {
        font-size: 0.8rem;
        color: #6a6f73;
        margin-bottom: 10px;
    }
    .course-price {
        font-weight: 800;
        font-size: 1.1rem;
        color: #1c1d1f;
    }
    .course-old-price {
        text-decoration: line-through;
        color: #6a6f73;
        font-size: 0.9rem;
        margin-left: 8px;
    }
    .badge-best-seller {
        background-color: #eceb98;
        color: #3d3c0a;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 4px 8px;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="hero-section text-center text-lg-start px-4 px-lg-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h1 class="hero-title">Đầu tư cho kiến thức là đầu tư sinh lời nhất</h1>
            <p class="hero-subtitle">Học từ các chuyên gia hàng đầu với hàng ngàn khóa học chất lượng cao về Lập trình, Thiết kế, Kinh doanh và nhiều hơn thế nữa.</p>
            
            <form action="{{ route('home') }}" method="GET">
                <div class="search-box d-flex mx-auto mx-lg-0">
                    <input type="text" name="q" class="form-control" placeholder="Bạn muốn học gì hôm nay?" value="{{ request('q') }}">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </form>
            
            <div class="mt-4 d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                <span class="small text-muted"><i class="fas fa-check-circle text-primary me-1"></i> 10k+ Khóa học</span>
                <span class="small text-muted"><i class="fas fa-check-circle text-primary me-1"></i> Giảng viên uy tín</span>
                <span class="small text-muted"><i class="fas fa-check-circle text-primary me-1"></i> Chứng chỉ hoàn thành</span>
            </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
            <img src="https://img.freepik.com/free-vector/online-learning-concept-illustration_114360-1111.jpg" alt="E-learning" class="img-fluid rounded-3">
        </div>
    </div>
</div>

<!-- Category Sections -->
<div class="container mb-5">
    <h3 class="section-title">Khám phá các chủ đề</h3>
    <div class="row g-3">
        @foreach($categories->take(8) as $cat)
            <div class="col-6 col-md-3">
                <a href="{{ route('home', ['category' => $cat->id]) }}" class="category-card">
                    <div class="category-icon">
                        @php
                            $icons = ['code', 'paint-brush', 'chart-line', 'camera', 'language', 'music', 'briefcase', 'database'];
                            $icon = $icons[$loop->index % count($icons)];
                        @endphp
                        <i class="fas fa-{{ $icon }}"></i>
                    </div>
                    <span class="fw-bold">{{ $cat->name }}</span>
                </a>
            </div>
        @endforeach
    </div>
</div>

<!-- Courses Section -->
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="section-title mb-0">Các khóa học mới nhất</h3>
            <p class="text-muted small mt-2">Dựa trên sở thích của bạn và các xu hướng mới nhất</p>
        </div>
        @if(request('category') || request('q'))
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Xóa bộ lọc</a>
        @endif
    </div>

    <div class="row g-4">
        @forelse($courses as $course)
            <div class="col-md-3 col-sm-6">
                <div class="card course-card">
                    <a href="{{ route('courses.show', $course->slug) }}" class="text-decoration-none">
                        <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                             class="card-img-top course-thumb" alt="{{ $course->title }}"
                             style="height: 160px; object-fit: cover;"
                             onerror="this.src='https://placehold.co/600x400?text=Course+Preview'">
                        
                        @if($course->price == 0)
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-success shadow-sm px-3 py-2 fw-bold" style="border-radius: 4px;">MIỄN PHÍ</span>
                            </div>
                        @endif
                             onerror="this.src='https://placehold.co/600x400?text=Course+Image'">
                        
                        <div class="card-body">
                            <h5 class="course-title text-dark">{{ $course->title }}</h5>
                            <p class="course-instructor mb-1">{{ optional($course->instructor)->name ?? 'Giảng viên ẩn danh' }}</p>
                            
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning small me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="text-muted small">({{ rand(40, 500) }})</span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                @if($course->price == 0)
                                    <span class="course-price text-success fw-bold">Miễn phí</span>
                                @elseif($course->sale_price)
                                    <span class="course-price">{{ number_format($course->sale_price, 0) }}₫</span>
                                    <span class="course-old-price">{{ number_format($course->price, 0) }}₫</span>
                                @else
                                    <span class="course-price">{{ number_format($course->price, 0) }}₫</span>
                                @endif
                            </div>
                            
                            @if($loop->first || $loop->iteration % 3 == 0)
                                <span class="badge badge-best-seller mt-2">Bán chạy nhất</span>
                            @endif
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="mb-4">
                    <i class="fas fa-search fa-4x text-muted opacity-25"></i>
                </div>
                <h5>Rất tiếc, chúng tôi không tìm thấy khóa học nào phù hợp</h5>
                <p class="text-muted">Hãy thử thay đổi từ khóa tìm kiếm hoặc lọc theo danh mục khác.</p>
                <a href="{{ route('home') }}" class="btn btn-primary px-4 mt-3">Quay lại trang chủ</a>
            </div>
        @endforelse
    </div>

    @if($courses->count() > 0)
        <div class="d-flex justify-content-center mt-5">
            {{ $courses->links() }}
        </div>
    @endif
</div>

<!-- Features Section -->
<div class="bg-light py-5 border-top border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fas fa-infinity text-primary fs-2 mb-3"></i>
                    <h5 class="fw-bold">Học trọn đời</h5>
                    <p class="small text-muted">Mua một lần, học mãi mãi trên mọi thiết bị máy tính hoặc điện thoại.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fas fa-certificate text-primary fs-2 mb-3"></i>
                    <h5 class="fw-bold">Chứng chỉ uy tín</h5>
                    <p class="small text-muted">Nhận chứng chỉ hoàn thành khóa học để làm đẹp hồ sơ xin việc của bạn.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fas fa-users text-primary fs-2 mb-3"></i>
                    <h5 class="fw-bold">Cộng đồng lớn</h5>
                    <p class="small text-muted">Tham gia cộng đồng học viên cùng chí hướng, hỗ trợ giải đáp thắc mắc 24/7.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

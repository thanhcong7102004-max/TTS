@extends('layouts.app')

@section('content')
<style>
    .cart-item {
        display: flex;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .cart-item:hover {
        background: #f9fafb;
    }

    .cart-item-image {
        width: 120px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .cart-item-details {
        flex: 1;
    }

    .cart-item-title {
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .cart-item-category {
        font-size: 14px;
        color: #64748b;
    }

    .cart-item-price {
        font-size: 18px;
        font-weight: 700;
        color: #6366f1;
        margin-right: 20px;
        min-width: 100px;
        text-align: right;
    }

    .cart-remove-btn {
        background: #fee2e2;
        color: #991b1b;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-remove-btn:hover {
        background: #fecaca;
        transform: scale(1.05);
    }

    .summary-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        position: sticky;
        top: 100px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .summary-row.total {
        border-top: 2px solid #cbd5e1;
        padding-top: 16px;
        margin-top: 16px;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .summary-row.total .price {
        color: #6366f1;
    }

    .checkout-btn {
        width: 100%;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: white;
        border: none;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 16px;
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    }

    .empty-cart {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-cart i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    .continue-shopping {
        background: transparent;
        border: 2px solid #6366f1;
        color: #6366f1;
        padding: 12px 24px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease;
        margin-top: 20px;
        text-decoration: none;
        display: inline-block;
    }

    .continue-shopping:hover {
        background: #6366f1;
        color: white;
    }

    .discount-section {
        background: #f1f5f9;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }

    .discount-input {
        display: flex;
        gap: 8px;
    }

    .discount-input input {
        flex: 1;
        border: 1px solid #cbd5e1;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 14px;
    }

    .discount-input button {
        background: #6366f1;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }
</style>

<div style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 24px; margin-bottom: 32px; border-radius: 16px;">
    <h1 style="font-size: 32px; font-weight: 700; margin: 0; color: #0f172a;">
        <i class="fas fa-shopping-cart" style="margin-right: 12px; color: #6366f1;"></i> Giỏ Hàng
    </h1>
    <p style="color: #64748b; margin: 8px 0 0 0;">Kiểm tra lại các khóa học trước khi thanh toán</p>
</div>

<div class="container-fluid px-lg-4" style="max-width: 1200px; margin: 0 auto;">
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            @if($courses->isEmpty())
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="empty-cart">
                        <i class="fas fa-shopping-bag"></i>
                        <h3 style="color: #334155; margin-bottom: 10px;">Giỏ hàng đang trống</h3>
                        <p style="color: #64748b; margin-bottom: 20px;">Hãy chọn cho mình một khóa học để bắt đầu học nhé!</p>
                        <a href="{{ route('explore') }}" class="continue-shopping">
                            <i class="fas fa-arrow-left me-2"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div style="padding: 20px 24px; border-bottom: 1px solid #f0f0f0; background: #f9fafb;">
                        <h5 style="margin: 0; font-weight: 600; color: #0f172a;">
                            {{ count($courses) }} khóa học trong giỏ
                        </h5>
                    </div>

                    @foreach($courses as $course)
                        <div class="cart-item">
                            <img 
                                src="{{ $course->thumbnail ? asset('storage/'.$course->thumbnail) : asset('products/course' . (($course->id % 5) + 1) . '.jpg') }}" 
                                alt="{{ $course->title }}"
                                class="cart-item-image"
                                onerror="this.src='https://placehold.co/120x70?text=Course'">

                            <div class="cart-item-details">
                                <div class="cart-item-title">{{ $course->title }}</div>
                                <div class="cart-item-category">
                                    <i class="fas fa-tag" style="margin-right: 6px;"></i>
                                    {{ $course->category->name ?? 'Uncategorized' }}
                                </div>
                                @if($course->sale_price && $course->sale_price < $course->price)
                                    <div style="margin-top: 8px; font-size: 12px;">
                                            <span style="color: #64748b; text-decoration: line-through;">{{ (int) $course->price }} VND</span>
                                        </div>
                                @endif
                            </div>

                            <div class="cart-item-price">
                                <span>{{ (int) ($course->sale_price ?? $course->price) }} VND</span>
                            </div>

                            <form action="{{ route('cart.remove', $course->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cart-remove-btn" title="Xóa khỏi giỏ">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 20px; padding: 16px; background: #e0f2fe; border-radius: 12px; border-left: 4px solid #0284c7;">
                    <i class="fas fa-info-circle" style="color: #0284c7; margin-right: 12px;"></i>
                    <span style="color: #0c4a6e;">Bạn sẽ được truy cập khóa học ngay sau khi thanh toán thành công</span>
                </div>
            @endif
        </div>

        <!-- Cart Summary -->
        @if(!$courses->isEmpty())
            <div class="col-lg-4">
                <div class="summary-card">
                    <h5 style="font-weight: 600; margin-bottom: 20px; color: #0f172a;">
                        <i class="fas fa-receipt" style="margin-right: 10px; color: #6366f1;"></i> Tóm tắt đơn hàng
                    </h5>

                    <div class="summary-row">
                        <span>Số lượng khóa học:</span>
                        <span style="font-weight: 600;">{{ count($courses) }}</span>
                    </div>

                        <div class="summary-row">
                        <span>Tổng tiền hàng:</span>
                        <span style="font-weight: 600;">{{ (int) $total }} VND</span>
                    </div>

                    @php
                        $discount = 0;
                        $discountPercentage = 5;
                        if(count($courses) > 1) {
                            $discount = ($total * $discountPercentage) / 100;
                        }
                    @endphp

                    @if($discount > 0)
                        <div class="summary-row" style="color: #059669;">
                            <span>Giảm giá ({{ $discountPercentage }}%):</span>
                            <span style="font-weight: 600;">-{{ (int) $discount }} VND</span>
                        </div>
                    @endif

                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span class="price">{{ (int) ($total - $discount) }} VND</span>
                    </div>

                    <!-- Payment Methods -->
                    <div style="background: white; border-radius: 12px; padding: 16px; margin-top: 20px;">
                        <h6 style="font-weight: 600; margin-bottom: 12px; color: #0f172a;">Phương thức thanh toán</h6>
                        <form method="POST" action="{{ route('checkout.process') }}">
                            @csrf

                            <div style="margin-bottom: 12px;">
                                <label style="display: flex; align-items: center; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                                    <input type="radio" name="payment_method" value="cod" checked style="margin-right: 12px; cursor: pointer;">
                                    <span style="font-weight: 500;">Thanh toán khi nhận hàng (COD)</span>
                                </label>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <label style="display: flex; align-items: center; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                                    <input type="radio" name="payment_method" value="vnpay" style="margin-right: 12px; cursor: pointer;">
                                    <span style="font-weight: 500;">Thanh toán online (VNPay)</span>
                                </label>
                            </div>

                            <button type="submit" class="checkout-btn" id="checkoutBtn">
                                <i class="fas fa-credit-card me-2"></i> Tiến hành thanh toán
                            </button>
                        </form>
                    </div>

                    <!-- Discount Code -->
                    <div class="discount-section">
                        <small style="color: #64748b;">Bạn có mã khuyến mãi?</small>
                        <div class="discount-input" style="margin-top: 8px;">
                            <input type="text" placeholder="Nhập mã khuyến mãi" id="couponCode" style="outline: none;">
                            <button onclick="applyCoupon()">Áp dụng</button>
                        </div>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div style="margin-top: 20px; padding: 16px; background: white; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center;">
                    <div style="display: flex; justify-content: space-around; margin-bottom: 12px;">
                        <div>
                            <i class="fas fa-lock" style="font-size: 24px; color: #6366f1; margin-bottom: 8px;"></i>
                            <small style="color: #64748b; display: block;">Thanh toán<br>an toàn</small>
                        </div>
                        <div>
                            <i class="fas fa-undo" style="font-size: 24px; color: #6366f1; margin-bottom: 8px;"></i>
                            <small style="color: #64748b; display: block;">Hoàn tiền<br>7 ngày</small>
                        </div>
                        <div>
                            <i class="fas fa-headset" style="font-size: 24px; color: #6366f1; margin-bottom: 8px;"></i>
                            <small style="color: #64748b; display: block;">Hỗ trợ<br>24/7</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    if (code) {
        alert('Mã ' + code + ' sẽ được áp dụng khi thanh toán');
    }
}
</script>
@endsection

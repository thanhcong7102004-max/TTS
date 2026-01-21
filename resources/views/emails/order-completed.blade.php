@component('mail::message')
# Xác nhận đơn hàng

Xin chào {{ $order->user->name }},

Đơn hàng của bạn đã được thanh toán thành công!

## Chi tiết đơn hàng

**Mã đơn hàng:** #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}  
**Ngày đặt:** {{ $order->created_at->format('d/m/Y H:i') }}  
**Phương thức thanh toán:** {{ $order->payment_method == 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt' }}

### Khóa học đã mua

@foreach($order->items as $item)
- **{{ $item->course->title }}** - {{ number_format($item->price, 0, ',', '.') }} VNĐ
@endforeach

**Tổng cộng:** {{ number_format($order->total_price, 0, ',', '.') }} VNĐ

---

Bây giờ bạn có thể bắt đầu học các khóa học của mình. Nhấn vào nút bên dưới để truy cập khóa học!

@component('mail::button', ['url' => url('/profile')])
Đến trang khóa học của tôi
@endcomponent

Cảm ơn bạn đã mua sắm!

Trân trọng,  
{{ config('app.name') }}
@endcomponent

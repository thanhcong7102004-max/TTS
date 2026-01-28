@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Order History</h3>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Courses</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <div style="max-width: 300px;">
                                @foreach($order->items as $item)
                                    <div class="text-muted small">{{ $item->course->title }}</div>
                                @endforeach
                            </div>
                        </td>
                        <td><strong>{{ (int) $order->total_price }} VND</strong></td>
                        <td>
                            @if($order->payment_method === 'cod' && in_array($order->status, ['awaiting', 'pending']))
                                <form action="{{ route('orders.change-payment-method', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-credit-card me-1"></i> Chuyển sang VNPay
                                    </button>
                                </form>
                            @else
                                {{ ucfirst($order->payment_method) }}
                            @endif
                        </td>
                        <td>
                            @switch($order->status)
                                @case('awaiting')
                                    <span class="badge bg-secondary">Chờ xác nhận</span>
                                    @break
                                @case('pending')
                                    <span class="badge bg-warning">Chờ xử lý</span>
                                    @break
                                @case('shipping')
                                    <span class="badge bg-info">Đang giao hàng</span>
                                    @break
                                @case('delivered')
                                @case('completed')
                                    <span class="badge bg-success">Hoàn Tất</span>
                                    @break
                                @case('cancelled')
                                @default
                                    <span class="badge bg-danger">Hủy</span>
                            @endswitch
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <p class="text-muted mb-0">No orders found. <a href="{{ route('home') }}">Start shopping</a></p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @endif

    <a href="{{ route('profile.show') }}" class="btn btn-secondary mt-4">Back to Profile</a>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Quản lý đơn hàng</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@forelse($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $order->order_code }}</strong> — Khách hàng: {{ $order->user->full_name }} ({{ $order->phone }})
            </div>
            <span class="badge bg-dark">{{ $order->status }}</span>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>Địa chỉ:</strong> {{ $order->shipping_address }} | <strong>Thanh toán:</strong> {{ $order->payment_method }}</p>
            <p class="mb-1"><strong>Ghi chú:</strong> {{ $order->note ?: 'Không có' }}</p>
            <ul class="mb-2">
                @foreach($order->orderDetails as $detail)
                    <li>
                        {{ $detail->product->product_name }} — SL: {{ $detail->quantity }} × {{ number_format($detail->unit_price_at_time, 0, ',', '.') }} đ
                    </li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-danger mb-0">Tổng tiền: {{ number_format($order->total_amount, 0, ',', '.') }} đ</h6>
                <form action="{{ route('admin.orders.status', $order->order_id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="status" class="form-select form-select-sm" style="width: 160px;">
                        <option value="PENDING" {{ $order->status == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                        <option value="CONFIRMED" {{ $order->status == 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED</option>
                        <option value="SHIPPING" {{ $order->status == 'SHIPPING' ? 'selected' : '' }}>SHIPPING</option>
                        <option value="COMPLETED" {{ $order->status == 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                        <option value="CANCELLED" {{ $order->status == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                    </select>
                    <button type="submit" class="btn btn-dark btn-sm">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">Chưa có đơn hàng nào.</p>
@endforelse
@endsection
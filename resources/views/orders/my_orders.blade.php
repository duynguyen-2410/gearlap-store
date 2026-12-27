@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Đơn hàng của tôi</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@forelse($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><strong>Mã đơn:</strong> {{ $order->order_code }}</span>
            <span class="badge bg-dark">{{ $order->status }}</span>
        </div>
        <div class="card-body">
            <ul class="mb-2">
                @foreach($order->orderDetails as $detail)
                    <li>
                        {{ $detail->product->product_name }} — SL: {{ $detail->quantity }} × {{ number_format($detail->unit_price_at_time, 0, ',', '.') }} đ
                    </li>
                @endforeach
            </ul>
            <p class="mb-0 fw-bold text-danger">Tổng tiền: {{ number_format($order->total_amount, 0, ',', '.') }} đ ({{ $order->payment_method }})</p>
        </div>
    </div>
@empty
    <p class="text-muted">Bạn chưa có đơn hàng nào.</p>
@endforelse
@endsection
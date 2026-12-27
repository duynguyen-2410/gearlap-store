@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Giỏ hàng của bạn</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(empty($cart))
    <div class="card p-4 text-center shadow-sm">
        <p class="text-muted mb-3">Giỏ hàng đang trống.</p>
        <a href="{{ route('home') }}" class="btn btn-dark">Quay lại mua sắm</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card shadow-sm p-3">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ number_format($item['price'], 0, ',', '.') }} đ</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td class="fw-bold text-danger">{{ number_format($subtotal, 0, ',', '.') }} đ</td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3">Tổng tiền: <span class="text-danger">{{ number_format($total, 0, ',', '.') }} đ</span></h5>
                <form action="{{ route('orders.checkout') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Địa chỉ giao hàng</label>
                        <input type="text" name="shipping_address" class="form-control" required value="{{ old('shipping_address', 'Ha Noi') }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" required value="{{ old('phone', '0901234567') }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Phương thức thanh toán</label>
                        <select name="payment_method" class="form-select">
                            <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                            <option value="BANK_TRANSFER">Chuyển khoản ngân hàng</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú đơn hàng</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Ví dụ: Giao giờ hành chính..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Đặt hàng ngay</button>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
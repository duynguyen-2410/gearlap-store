@extends('layouts.app')

@section('content')
<a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">← Quay lại trang chủ</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm p-4 mb-4">
    <div class="row g-4">
        <div class="col-md-5">
            <img src="{{ asset($product->image_url) }}" class="img-fluid rounded border" alt="{{ $product->product_name }}" onerror="this.src='https://via.placeholder.com/400x300?text=GearLap'">
        </div>
        <div class="col-md-7">
            <span class="badge bg-secondary mb-2">{{ $product->category->category_name }}</span>
            <span class="badge bg-dark mb-2">{{ $product->brand->brand_name }}</span>
            <h3 class="fw-bold">{{ $product->product_name }}</h3>
            <h4 class="text-danger fw-bold my-3">{{ number_format($product->price, 0, ',', '.') }} đ</h4>
            <p><strong>Tình trạng kho:</strong> Còn {{ $product->stock_quantity }} sản phẩm</p>
            <p>{{ $product->description }}</p>

            <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="d-flex gap-2 mt-4">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control" style="width: 90px;">
                <button type="submit" class="btn btn-dark">Thêm vào giỏ hàng</button>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm p-4">
    <h5 class="fw-bold mb-3">Đánh giá sản phẩm ({{ $product->reviews->count() }})</h5>

    @auth
        <form action="{{ route('reviews.store', $product->product_id) }}" method="POST" class="mb-4">
            @csrf
            <div class="row g-2">
                <div class="col-md-2">
                    <select name="rating" class="form-select">
                        <option value="5">5 ★</option>
                        <option value="4">4 ★</option>
                        <option value="3">3 ★</option>
                        <option value="2">2 ★</option>
                        <option value="1">1 ★</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <input type="text" name="comment" class="form-control" placeholder="Viết đánh giá của bạn..." required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark">Gửi</button>
                </div>
            </div>
        </form>
    @else
        <p class="text-muted small mb-4">Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để gửi đánh giá sản phẩm.</p>
    @endauth

    @forelse($product->reviews as $review)
        <div class="border-bottom pb-2 mb-2">
            <strong>{{ $review->user->full_name }}</strong>
            <span class="text-warning ms-2">{{ str_repeat('★', $review->rating) }}</span>
            <p class="mb-0 text-muted">{{ $review->comment }}</p>
        </div>
    @empty
        <p class="text-muted mb-0">Chưa có đánh giá nào cho sản phẩm này.</p>
    @endforelse
</div>
@endsection
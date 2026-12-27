@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <form action="{{ route('home') }}" method="GET" class="row g-2 bg-white p-3 rounded shadow-sm">
            <div class="col-md-4">
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Tìm tên chuột, bàn phím...">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category_id }}" {{ request('category_id') == $cat->category_id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="brand_id" class="form-select">
                    <option value="">-- Tất cả thương hiệu --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->brand_id }}" {{ request('brand_id') == $brand->brand_id ? 'selected' : '' }}>
                            {{ $brand->brand_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Lọc / Tìm</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($product->image_url) }}" class="card-img-top" alt="{{ $product->product_name }}" style="height: 180px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/300x180?text=GearLap'">
                <div class="card-body d-flex flex-column">
                    <small class="text-muted">{{ $product->brand->brand_name }} • {{ $product->category->category_name }}</small>
                    <h6 class="card-title mt-1 fw-bold">{{ $product->product_name }}</h6>
                    <p class="text-danger fw-bold mb-2">{{ number_format($product->price, 0, ',', '.') }} đ</p>
                    <div class="mt-auto d-grid gap-1">
                        <a href="{{ route('products.show', $product->product_id) }}" class="btn btn-outline-dark btn-sm">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Không tìm thấy sản phẩm nào phù hợp.</p>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->withQueryString()->links() }}
</div>
@endsection
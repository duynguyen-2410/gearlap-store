@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Bảng điều khiển Quản trị</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark btn-sm">Danh mục</a>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-dark btn-sm">Thương hiệu</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark btn-sm">Người dùng</a>
        <a href="{{ route('admin.products') }}" class="btn btn-dark btn-sm">Sản phẩm</a>
        <a href="{{ route('admin.orders') }}" class="btn btn-outline-dark btn-sm">Đơn hàng</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <small class="text-muted">Tổng sản phẩm</small>
            <h2 class="fw-bold mt-2 mb-0">{{ $totalProducts }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <small class="text-muted">Tổng đơn hàng</small>
            <h2 class="fw-bold mt-2 mb-0">{{ $totalOrders }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center border-warning">
            <small class="text-muted">Đơn chờ duyệt</small>
            <h2 class="fw-bold text-warning mt-2 mb-0">{{ $pendingOrders }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center border-success">
            <small class="text-muted">Doanh thu (Đã hoàn thành)</small>
            <h2 class="fw-bold text-success mt-2 mb-0">{{ number_format($totalRevenue, 0, ',', '.') }} đ</h2>
        </div>
    </div>
</div>
@endsection
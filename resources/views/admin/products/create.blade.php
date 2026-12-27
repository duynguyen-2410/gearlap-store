@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Thêm sản phẩm mới</h3>
    <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm p-4">
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="product_name" value="{{ old('product_name') }}" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Thương hiệu</label>
                <select name="brand_id" class="form-select" required>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->brand_id }}">{{ $brand->brand_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Giá bán (VNĐ)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control" min="0" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số lượng tồn kho</label>
                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 10) }}" class="form-control" min="0" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Đường dẫn ảnh (VD: images/g102.jpg)</label>
            <input type="text" name="image_url" value="{{ old('image_url') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-dark">Lưu sản phẩm</button>
    </form>
</div>
@endsection
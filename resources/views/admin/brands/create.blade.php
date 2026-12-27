@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Thêm thương hiệu</h3>
    <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<div class="card shadow-sm p-4">
    <form action="{{ route('admin.brands.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label class="form-label">Tên thương hiệu</label><input type="text" name="brand_name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <button type="submit" class="btn btn-dark">Lưu</button>
    </form>
</div>
@endsection
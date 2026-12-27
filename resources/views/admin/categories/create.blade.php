@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Thêm danh mục</h3>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<div class="card shadow-sm p-4">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label class="form-label">Tên danh mục</label><input type="text" name="category_name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <button type="submit" class="btn btn-dark">Lưu</button>
    </form>
</div>
@endsection
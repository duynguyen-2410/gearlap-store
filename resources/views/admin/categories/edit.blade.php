@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Sửa danh mục</h3>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<div class="card shadow-sm p-4">
    <form action="{{ route('admin.categories.update', $category->category_id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Tên danh mục</label><input type="text" name="category_name" value="{{ $category->category_name }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea></div>
        <button type="submit" class="btn btn-dark">Cập nhật</button>
    </form>
</div>
@endsection
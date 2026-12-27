@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Quản lý Danh mục</h3>
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-dark btn-sm">+ Thêm danh mục</a>
    </div>
</div>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<div class="card shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Tên danh mục</th><th>Mô tả</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($categories as $item)
            <tr>
                <td>{{ $item->category_id }}</td>
                <td class="fw-bold">{{ $item->category_name }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.categories.edit', $item->category_id) }}" class="btn btn-outline-primary btn-sm">Sửa</a>
                    <form action="{{ route('admin.categories.destroy', $item->category_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa danh mục này?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
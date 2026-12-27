@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Quản lý Thương hiệu</h3>
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-dark btn-sm">+ Thêm thương hiệu</a>
    </div>
</div>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<div class="card shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Tên thương hiệu</th><th>Mô tả</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($brands as $item)
            <tr>
                <td>{{ $item->brand_id }}</td>
                <td class="fw-bold">{{ $item->brand_name }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.brands.edit', $item->brand_id) }}" class="btn btn-outline-primary btn-sm">Sửa</a>
                    <form action="{{ route('admin.brands.destroy', $item->brand_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa thương hiệu này?')">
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
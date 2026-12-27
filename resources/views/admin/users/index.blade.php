@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Quản lý Người dùng</h3>
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-dark btn-sm">+ Thêm người dùng</a>
    </div>
</div>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<div class="card shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Vai trò</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($users as $item)
            <tr>
                <td>{{ $item->user_id }}</td>
                <td class="fw-bold">{{ $item->full_name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->phone }}</td>
                <td><span class="badge bg-dark">{{ $item->role }}</span></td>
                <td class="text-end">
                    <a href="{{ route('admin.users.edit', $item->user_id) }}" class="btn btn-outline-primary btn-sm">Sửa</a>
                    <form action="{{ route('admin.users.destroy', $item->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa người dùng này?')">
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
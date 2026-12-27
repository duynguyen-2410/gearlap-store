@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Sửa người dùng</h3>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<div class="card shadow-sm p-4">
    <form action="{{ route('admin.users.update', $user->user_id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Họ tên</label><input type="text" name="full_name" value="{{ $user->full_name }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ $user->email }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Mật khẩu mới (bỏ trống nếu không đổi)</label><input type="password" name="password" class="form-control"></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Số điện thoại</label><input type="text" name="phone" value="{{ $user->phone }}" class="form-control"></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select">
                    <option value="CUSTOMER" {{ $user->role == 'CUSTOMER' ? 'selected' : '' }}>CUSTOMER</option>
                    <option value="STAFF" {{ $user->role == 'STAFF' ? 'selected' : '' }}>STAFF</option>
                    <option value="ADMIN" {{ $user->role == 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                </select>
            </div>
        </div>
        <div class="mb-3"><label class="form-label">Địa chỉ</label><input type="text" name="address" value="{{ $user->address }}" class="form-control"></div>
        <button type="submit" class="btn btn-dark">Cập nhật</button>
    </form>
</div>
@endsection
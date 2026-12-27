<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLap Store - Chuột & Bàn phím Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">GearLap Store</a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm">
                    Giỏ hàng ({{ count(session('cart', [])) }})
                </a>

                @auth
                    @if(in_array(Auth::user()->role, ['ADMIN', 'STAFF']))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-bold">Quản trị</a>
                    @endif
                    <a href="{{ route('orders.my') }}" class="btn btn-outline-info btn-sm">Đơn của tôi</a>
                    <span class="text-white small ms-2">Xin chào, <strong>{{ Auth::user()->full_name }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Đăng ký</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @yield('content')
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <small>© 2026 GearLap Store - Đồ án Website Bán Chuột & Bàn phím Laptop</small>
    </footer>
</body>
</html>
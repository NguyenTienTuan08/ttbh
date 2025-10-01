<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Trung Tâm Bảo Hành & Sửa Chữa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                💻 Trung Tâm Bảo Hành & Sửa Chữa
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHome">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarHome">
                <ul class="navbar-nav ms-auto">
                    {{-- Menu chính --}}
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">🏠 Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">ℹ️ Về Chúng Tôi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">📞 Liên Hệ</a></li>

                    {{-- Kiểm tra đăng nhập --}}
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">🔑 Đăng nhập</a>
                    </li>
                    @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> Xin chào, {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">

                            {{-- Thanhvien --}}
                            @if(auth()->user()->role == 'Thanhvien')
                            <li><a class="dropdown-item" href="{{ route('member.dashboard') }}">📊 Bảng Điều Khiển</a></li>
                            <li><a class="dropdown-item" href="{{ route('member.profile') }}">👤 Hồ Sơ Tài Khoản</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('member.service_tag.form') }}">🔍 Kiểm tra Service Tag</a></li>
                            <li><a class="dropdown-item" href="{{ route('member.warranty.create','EXAMPLE') }}">📝 Tạo Phiếu Bảo Hành</a></li>
                            <li><a class="dropdown-item" href="{{ route('member.repair.create','EXAMPLE') }}">🛠 Tạo Phiếu Sửa Chữa</a></li>
                            @endif

                            {{-- Kythuat --}}
                            @if(auth()->user()->role == 'Kythuat')
                            <li><a class="dropdown-item" href="{{ route('technician.profile') }}">👤 Hồ Sơ Tài Khoản</a></li>
                            <li><a class="dropdown-item" href="{{ route('technician.dashboard') }}">📋 Bảng Điều Khiển</a></li>
                            @endif

                            {{-- Khachhang --}}
                            @if(auth()->user()->role == 'Khachhang')
                            <li><a class="dropdown-item" href="{{ route('customer.profile') }}">👤 Hồ Sơ Tài Khoản</a></li>
                            <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">📋 Bảng Điều Khiển</a></li>
                            @endif

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">🚪 Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Nội dung chính --}}
    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <small>&copy; {{ date('Y') }} Trung Tâm Bảo Hành & Sửa Chữa</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
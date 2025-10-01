<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
            <h4 class="mb-4">⚙️ Admin Panel</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">🏠 Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link text-white">👤 Quản lý tài khoản</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.laptops.index') }}" class="nav-link text-white">💻 Quản lý Laptop</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.warranty_tickets.index') }}" class="nav-link text-white">📑 Phiếu Bảo Hành</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.repair_tickets.index') }}" class=" nav-link text-white">🔧 Phiếu Sửa Chữa</a>
                </li>
                <li class="nav-item mt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger w-100">🚪 Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Nội dung chính -->
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3">
        <medium>&copy; {{ date('Y') }} Hệ thống Quản lý bảo hành & sửa chữa - Quản Trị Viên</medium>
    </footer>
</body>

</html>
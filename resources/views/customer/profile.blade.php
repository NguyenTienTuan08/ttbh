@extends('layouts.customer')

@section('title', 'Hồ sơ tài khoản')

@section('content')
<div class="container">

    {{-- Hồ sơ tài khoản --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-person-lines-fill"></i> Hồ sơ tài khoản
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $user->phone) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="address" class="form-control"
                        value="{{ old('address', $user->address) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày tạo tài khoản</label>
                    <input type="text" class="form-control"
                        value="{{ $user->created_at->format('d/m/Y H:i') }}" disabled>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Đổi mật khẩu --}}
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <i class="bi bi-key-fill"></i> Đổi mật khẩu
        </div>
        <div class="card-body">
            <form action="{{ route('customer.profile.changePassword') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Xác nhận mật khẩu mới</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-shield-lock"></i> Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
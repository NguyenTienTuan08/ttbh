@extends('layouts.member')

@section('title', 'Hồ sơ tài khoản')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    👤 Hồ sơ tài khoản
                </div>
                <div class="card-body">

                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('member.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Họ tên --}}
                        <div class="mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>

                        {{-- Số điện thoại --}}
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control">
                        </div>

                        {{-- Địa chỉ --}}
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" name="address" value="{{ old('address', $user->address ?? '') }}" class="form-control">
                        </div>

                        {{-- Ngày tạo --}}
                        <div class="mb-3">
                            <label class="form-label">Ngày tạo tài khoản</label>
                            <input type="text" class="form-control" value="{{ $user->created_at->format('d/m/Y H:i') }}" readonly>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
                            <button type="submit" class="btn btn-success">💾 Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Form đổi mật khẩu --}}
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-warning">
                    🔑 Đổi mật khẩu
                </div>
                <div class="card-body">
                    <form action="{{ route('member.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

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

                        <button type="submit" class="btn btn-warning">🔄 Đổi mật khẩu</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
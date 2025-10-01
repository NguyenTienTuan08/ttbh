@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-pencil-square"></i> Chỉnh sửa tài khoản</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Họ tên</label>
            <input type="text" class="form-control" id="name" name="name"
                value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="username" name="username"
                value="{{ old('username', $user->username) }}" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" id="phone" name="phone"
                value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Địa chỉ</label>
            <textarea class="form-control" id="address" name="address">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Vai trò</label>
            <select name="role" id="role" class="form-select">
                <option value="Admin" {{ $user->role=='Admin' ? 'selected':'' }}>Admin</option>
                <option value="Kythuat" {{ $user->role=='Kythuat' ? 'selected':'' }}>Kỹ thuật</option>
                <option value="Thanhvien" {{ $user->role=='Thanhvien' ? 'selected':'' }}>Thành viên</option>
                <option value="Khachhang" {{ $user->role=='Khachhang' ? 'selected':'' }}>Khách hàng</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu thay đổi</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
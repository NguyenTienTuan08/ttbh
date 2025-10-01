@extends('layouts.technician')

@section('title', 'Hồ sơ tài khoản')

@section('content')
<div class="container">

    {{-- Khu vực hiển thị thông báo --}}
    <div id="alert-area"></div>

    {{-- Hồ sơ tài khoản --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-person-lines-fill"></i> Hồ sơ tài khoản
        </div>
        <div class="card-body">
            <form id="profileForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ $user->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ $user->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ $user->phone }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="address" class="form-control"
                        value="{{ $user->address }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày tạo tài khoản</label>
                    <input type="text" class="form-control"
                        value="{{ $user->created_at->format('d/m/Y H:i') }}" disabled>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('technician.dashboard') }}" class="btn btn-secondary">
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
            <form id="passwordForm">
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

{{-- Script AJAX --}}
<script>
    function showAlert(type, message) {
        document.getElementById('alert-area').innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show mt-3" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    // Cập nhật hồ sơ
    document.getElementById('profileForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        let res = await fetch("{{ route('technician.profile.update') }}", {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        });

        let data = await res.json();
        if (data.success) {
            showAlert('success', data.message);
        } else {
            showAlert('danger', data.message || 'Có lỗi xảy ra!');
        }
    });

    // Đổi mật khẩu
    document.getElementById('passwordForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        let res = await fetch("{{ route('technician.profile.changePassword') }}", {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        });

        let data = await res.json();
        if (data.success) {
            showAlert('success', data.message);
            this.reset();
        } else {
            showAlert('danger', data.message || 'Có lỗi xảy ra!');
        }
    });
</script>
@endsection
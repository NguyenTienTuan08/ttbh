@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Thêm Phiếu Bảo Hành</h2>

    <form action="{{ route('admin.warranty_tickets.store') }}" method="POST">
        @csrf
        {{-- Người lập phiếu --}}
        <div class="mb-3">
            <label class="form-label">Người lập phiếu</label>
            <input type="text" class="form-control" value="{{ auth()->user()->name ?? '' }}" readonly>
            <input type="hidden" name="created_by" value="{{ auth()->id() }}">
        </div>
        <div class="mb-3">
            <label>Họ tên khách hàng</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
            @error('phone')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <!-- Service Tag -->
        <div class="mb-3">
            <label>Nhập Service Tag</label>
            <input type="text" id="service_tag" name="service_tag" class="form-control" maxlength="7" required>
            <div id="service_tag_msg" class="text-danger mt-1"></div>
            <div id="laptop_info" class="alert alert-info mt-2 d-none"></div>
        </div>

        <!-- Nút xác nhận -->
        <button type="button" id="btnCheck" class="btn btn-warning mb-3">Xác Nhận</button>
        {{-- Kỹ thuật viên --}}
        <div class="mb-3">
            <label class="form-label">Kỹ thuật viên</label>
            <select name="technician_id" class="form-select" required>
                <option value="">-- Chọn kỹ thuật viên --</option>
                @foreach($technicians as $tech)
                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Mô tả chi tiết</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        {{-- Trạng thái --}}
        <div class="mb-3 mt-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-control">
                <option value="Chờ Xử Lý">Chờ Xử Lý</option>
                <option value="Đang Xử Lý">Đang Xử Lý</option>
                <option value="Hoàn Thành">Hoàn Thành</option>
                <option value="Đã Huỷ">Đã Huỷ</option>
                <option value="Đã Trả Máy">Đã Trả Máy</option>
                <option value="Chưa Trả Máy">Chưa Trả Máy</option>
            </select>
        </div>

        <button type="submit" id="btnSave" class="btn btn-success" disabled>Lưu</button>
        <a href="{{ route('admin.warranty_tickets.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<script>
    document.getElementById('btnCheck').addEventListener('click', function() {
        let serviceTag = document.getElementById('service_tag').value.trim();
        let msg = document.getElementById('service_tag_msg');
        let laptopInfo = document.getElementById('laptop_info');
        let btnSave = document.getElementById('btnSave');

        msg.textContent = "";
        laptopInfo.classList.add('d-none');
        btnSave.disabled = true;

        if (serviceTag.length !== 7) {
            msg.textContent = "Service Tag phải đúng 7 ký tự!";
            return;
        }

        fetch(`/admin/warranty_tickets/check/${serviceTag}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'error') {
                    msg.textContent = data.message;
                } else if (data.status === 'expired') {
                    msg.innerHTML = `
                        ${data.message} <br>
                        <a href="${data.redirect}" class="btn btn-danger mt-2">Tạo Phiếu Sửa Chữa</a>
                    `;
                } else {
                    laptopInfo.classList.remove('d-none');
                    laptopInfo.innerHTML = `
                        <strong>${data.laptop.name}</strong><br>
                        Cấu hình: ${data.laptop.cauhinh}<br>
                        Bảo hành: ${data.laptop.warranty_start} → ${data.laptop.warranty_end}
                    `;
                    btnSave.disabled = false;
                }
            })
            .catch(() => {
                msg.textContent = "Lỗi kết nối, vui lòng thử lại!";
            });
    });

    document.getElementById('btnSave').addEventListener('click', function(e) {
        e.preventDefault();

        let serviceTag = document.getElementById('service_tag').value.trim();
        let msg = document.getElementById('service_tag_msg');
        let form = this.closest('form');

        fetch(`/admin/warranty_tickets/check-duplicate/${serviceTag}`)
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    msg.textContent = "Service Tag này đã có phiếu bảo hành!";
                } else {
                    form.submit();
                }
            })
            .catch(() => {
                msg.textContent = "Không thể kiểm tra Service Tag, vui lòng thử lại!";
            });
    });
</script>

@endsection
@extends('layouts.member')

@section('title', 'Tạo Phiếu Bảo Hành')

@section('content')
<div class="container">
    <h2 class="mb-4">Thêm Phiếu Bảo Hành</h2>

    <form id="warrantyForm" action="{{ route('member.warranty.store') }}" method="POST">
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
            <input type="text" id="service_tag" name="service_tag" class="form-control" maxlength="7" value="{{ $service_tag ?? '' }}" required>
            <div id="service_tag_msg" class="mt-2"></div>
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

        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-select">
                <option value="Chờ Xử Lý">Chờ Xử Lý</option>
                <option value="Đang Xử Lý">Đang Xử Lý</option>
                <option value="Hoàn Thành">Hoàn Thành</option>
                <option value="Đã Huỷ">Đã Huỷ</option>
            </select>
        </div>

        <button type="submit" id="btnSave" class="btn btn-success" disabled>Lưu</button>
        <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<script>
    let checked = false;

    document.getElementById('btnCheck').addEventListener('click', function() {
        let serviceTag = document.getElementById('service_tag').value.trim();
        let msg = document.getElementById('service_tag_msg');
        let laptopInfo = document.getElementById('laptop_info');
        let btnSave = document.getElementById('btnSave');

        msg.innerHTML = "";
        laptopInfo.classList.add('d-none');
        btnSave.disabled = true;
        checked = false;

        if (serviceTag.length !== 7) {
            msg.innerHTML = `<span class="text-danger">❌ Service Tag phải đúng 7 ký tự!</span>`;
            return;
        }

        msg.innerHTML = `<span class="text-primary">⏳ Đang kiểm tra...</span>`;

        fetch(`{{ route('member.service_tag.check') }}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    service_tag: serviceTag
                })
            })
            .then(res => res.json())
            .then(data => {
                laptopInfo.classList.add('d-none');
                btnSave.disabled = true;
                checked = false;

                if (data.status === 'error') {
                    msg.innerHTML = `<span class="text-danger">${data.message}</span>`;
                } else if (data.status === 'valid_no_ticket') {
                    // ✅ Máy còn bảo hành - chưa có phiếu
                    laptopInfo.classList.remove('d-none');
                    laptopInfo.innerHTML = `
                        <strong>${data.laptop.name}</strong><br>
                        Cấu hình: ${data.laptop.cauhinh}<br>
                        Bảo hành: ${data.laptop.warranty_start} → ${data.laptop.warranty_end}
                    `;
                    msg.innerHTML = `<span class="text-success">✅ Máy còn bảo hành, vui lòng điền phiếu bảo hành.</span>`;
                    btnSave.disabled = false;
                    checked = true;
                } else if (data.status === 'valid_with_warranty_ticket') {
                    msg.innerHTML = `<span class="text-warning">⚠ Máy còn bảo hành, đã có phiếu bảo hành. Không cho phép tạo thêm.</span>`;
                } else if (data.status === 'valid_with_repair_ticket') {
                    msg.innerHTML = `<span class="text-warning">⚠ Máy còn bảo hành nhưng đã có phiếu sửa chữa. Không cho phép tạo thêm.</span>`;
                } else if (data.status === 'expired_no_ticket') {
                    msg.innerHTML = `
                        <span class="text-danger">❌ Máy đã hết bảo hành.</span><br>
                        <a href="/member/repair/create/${data.laptop.service_tag}" class="btn btn-danger mt-2">🛠️ Tạo Phiếu Sửa Chữa</a>
                    `;
                } else if (data.status === 'expired_with_ticket') {
                    msg.innerHTML = `<span class="text-secondary">⚠ Máy đã hết bảo hành và đã có phiếu sửa chữa. Không tạo thêm.</span>`;
                }
            })
            .catch(() => {
                msg.innerHTML = `<span class="text-danger">❌ Lỗi kết nối, vui lòng thử lại!</span>`;
            });
    });

    // Bắt buộc phải check trước khi lưu
    document.getElementById('warrantyForm').addEventListener('submit', function(e) {
        if (!checked) {
            e.preventDefault();
            alert("⚠️ Vui lòng bấm nút Xác Nhận Service Tag trước khi lưu!");
        }
    });
</script>
@endsection
@extends('layouts.member')

@section('title', 'Tạo Phiếu Sửa Chữa')

@section('content')
<div class="container">
    <h2 class="mb-4">🛠 Thêm Phiếu Sửa Chữa</h2>

    {{-- Hiển thị lỗi --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{!! $error !!}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('member.repair.store') }}" method="POST" id="repairForm">
        @csrf

        {{-- Người lập phiếu --}}
        <div class="mb-3">
            <label class="form-label">Người lập phiếu</label>
            <input type="text" class="form-control" value="{{ auth()->user()->name ?? 'Khách vãng lai' }}" readonly>
            <input type="hidden" name="created_by" value="{{ auth()->id() }}">
        </div>

        {{-- Service Tag + Nút Xác nhận --}}
        <div class="mb-3">
            <label class="form-label">Service Tag</label>
            <div class="input-group">
                <input type="text" name="service_tag" id="serviceTagInput"
                    class="form-control" maxlength="7"
                    value="{{ $service_tag ?? old('service_tag') }}" required>
                <button type="button" class="btn btn-primary" id="checkTagBtn">Xác nhận</button>
            </div>
            <div id="serviceTagResult" class="mt-2"></div>
        </div>

        {{-- Thông tin khách hàng --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Họ tên khách hàng</label>
                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
            </div>
            <div class="mb-3">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                @error('phone')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
        </div>

        {{-- Kỹ thuật viên --}}
        <div class="mb-3">
            <label class="form-label">Kỹ thuật viên</label>
            <select name="technician_id" class="form-select" required>
                <option value="">-- Chọn kỹ thuật viên --</option>
                @foreach($technicians as $tech)
                <option value="{{ $tech->id }}" {{ old('technician_id') == $tech->id ? 'selected' : '' }}>
                    {{ $tech->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Bảng chi tiết sửa chữa --}}
        <h5 class="mt-4">Chi tiết sửa chữa</h5>
        <table class="table table-bordered align-middle" id="repairTable">
            <thead class="table-light">
                <tr>
                    <th width="55%">Mô tả chi tiết</th>
                    <th width="30%">Chi phí sửa (VNĐ)</th>
                    <th width="15%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="repairs[0][description]" class="form-control" required></td>
                    <td><input type="number" name="repairs[0][cost]" class="form-control cost-input" value="0" required></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button>
                    </td>
                </tr>
            </tbody>
        </table>
        <button type="button" id="addRow" class="btn btn-secondary btn-sm">+ Thêm dòng</button>

        {{-- Tổng chi phí --}}
        <div class="mt-3">
            <label class="form-label"><strong>Tổng chi phí:</strong></label>
            <input type="hidden" id="totalCost" name="total_cost" value="0">
            <input type="text" id="totalCostDisplay" class="form-control" value="0" readonly>
        </div>

        {{-- Trạng thái --}}
        <div class="mb-3 mt-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="Chờ Xử Lý" {{ old('status') == 'Chờ Xử Lý' ? 'selected' : '' }}>Chờ Xử Lý</option>
                <option value="Đang Xử Lý" {{ old('status') == 'Đang Xử Lý' ? 'selected' : '' }}>Đang Xử Lý</option>
                <option value="Hoàn Thành" {{ old('status') == 'Hoàn Thành' ? 'selected' : '' }}>Hoàn Thành</option>
                <option value="Đã Huỷ" {{ old('status') == 'Đã Huỷ' ? 'selected' : '' }}>Đã Huỷ</option>
            </select>
        </div>

        <button type="submit" id="saveBtn" class="btn btn-success" disabled>💾 Lưu</button>
        <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
    </form>
</div>

{{-- Script --}}
<script>
    document.addEventListener("DOMContentLoaded", () => {
        let rowIndex = 1;

        // Thêm dòng
        document.getElementById("addRow").addEventListener("click", () => {
            const tableBody = document.querySelector("#repairTable tbody");
            const newRow = document.createElement("tr");

            newRow.innerHTML = `
                <td><input type="text" name="repairs[${rowIndex}][description]" class="form-control" required></td>
                <td><input type="number" name="repairs[${rowIndex}][cost]" class="form-control cost-input" value="0" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button></td>
            `;
            tableBody.appendChild(newRow);
            rowIndex++;
        });

        // Xóa dòng
        document.addEventListener("click", e => {
            if (e.target.classList.contains("remove-row")) {
                e.target.closest("tr").remove();
                updateTotal();
            }
        });

        // Tính tổng chi phí
        document.addEventListener("input", e => {
            if (e.target.classList.contains("cost-input")) {
                updateTotal();
            }
        });

        function updateTotal() {
            let total = 0;
            document.querySelectorAll(".cost-input").forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            document.getElementById("totalCost").value = total.toFixed(2);
            document.getElementById("totalCostDisplay").value = total.toLocaleString("vi-VN");
        }

        // Check Service Tag
        document.getElementById("checkTagBtn").addEventListener("click", () => {
            let tag = document.getElementById("serviceTagInput").value.trim();
            let result = document.getElementById("serviceTagResult");
            let saveBtn = document.getElementById("saveBtn");

            if (tag.length !== 7) {
                result.innerHTML = `<div class="text-danger">❌ Service Tag phải có 7 ký tự!</div>`;
                saveBtn.disabled = true;
                return;
            }

            fetch("{{ route('member.service_tag.check') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        service_tag: tag
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "error") {
                        result.innerHTML = `<div class="text-danger">${data.message}</div>`;
                        saveBtn.disabled = true;
                    } else if (data.status === "expired_no_ticket") {
                        result.innerHTML = `<div class="text-success">✅ Service Tag hợp lệ, có thể tạo phiếu sửa chữa.</div>`;
                        saveBtn.disabled = false;
                    } else {
                        result.innerHTML = `<div class="text-warning">⚠ ${data.message}</div>`;
                        saveBtn.disabled = true;
                    }
                })
                .catch(() => {
                    result.innerHTML = `<div class="text-danger">❌ Lỗi khi kiểm tra Service Tag!</div>`;
                    saveBtn.disabled = true;
                });
        });
    });
</script>
@endsection
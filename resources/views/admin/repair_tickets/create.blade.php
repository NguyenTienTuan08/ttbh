@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Tạo Phiếu Sửa Chữa</h2>

    <form action="{{ route('admin.repair_tickets.store') }}" method="POST">
        @csrf

        {{-- Người lập phiếu --}}
        <div class="mb-3">
            <label class="form-label">Người lập phiếu</label>
            @if(Auth::check())
            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
            <input type="hidden" name="created_by" value="{{ Auth::id() }}">
            @else
            <input type="text" class="form-control" value="Khách vãng lai" readonly>
            @endif
        </div>

        {{-- Thông tin khách hàng --}}
        <div class="mb-3">
            <label class="form-label">Họ tên khách hàng</label>
            <input type="text" name="customer_name" id="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                value="{{ old('phone', $repair_ticket->phone ?? '') }}" required>
            @error('phone')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="address" id="address" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>

        <div class="mb-3">
            <label for="service_tag" class="form-label">Service Tag</label>
            <div class="input-group">
                <input type="text" id="service_tag" name="service_tag" class="form-control" required>
                <button type="button" id="btnCheckServiceTag" class="btn btn-warning">Xác nhận</button>
            </div>
            <div id="deviceInfo" class="mt-2 text-sm"></div>
        </div>
        <div id="deviceInfo" class="mt-2 text-sm hidden"></div>
        <div id="createBtnWrapper" class="mt-2"></div>
        {{-- Kỹ thuật viên --}}
        <div class="mb-3">
            <label class="form-label">Kỹ thuật viên</label>
            <select name="technician_id" class="form-control" required>
                <option value="">-- Chọn kỹ thuật viên --</option>
                @foreach($technicians as $tech)
                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Bảng mô tả chi tiết + chi phí --}}
        <h5 class="mt-4">Chi tiết sửa chữa</h5>
        <table class="table table-bordered" id="repairTable">
            <thead>
                <tr>
                    <th>Mô tả chi tiết</th>
                    <th>Chi phí sửa (VNĐ)</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="repairs[0][description]" class="form-control" required></td>
                    <td><input type="number" name="repairs[0][cost]" class="form-control cost-input" value="0" required></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button></td>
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
            <select name="status" class="form-control">
                <option value="Chờ Xử Lý">Chờ Xử Lý</option>
                <option value="Đang Xử Lý">Đang Xử Lý</option>
                <option value="Hoàn Thành">Hoàn Thành</option>
                <option value="Đã Huỷ">Đã Huỷ</option>
                <option value="Đã Thanh Toán">Đã Thanh Toán</option>
                <option value="Chưa Thanh Toán">Đã Xử Lý, Chưa Thanh Toán</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('admin.repair_tickets.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

{{-- Script --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btnCheckServiceTag = document.getElementById("btnCheckServiceTag");
        const serviceTagInput = document.getElementById("service_tag");
        const deviceInfoDiv = document.getElementById("deviceInfo");
        const btnWrapper = document.getElementById("createBtnWrapper");
        const submitBtn = document.querySelector("button[type='submit']");

        function checkServiceTag(serviceTag) {
            fetch("{{ route('admin.repair_tickets.check_service_tag') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        service_tag: serviceTag
                    })
                })
                .then(response => response.json())
                .then(data => {
                    deviceInfoDiv.style.display = "block";
                    btnWrapper.innerHTML = ""; // reset nút cũ
                    submitBtn.disabled = true; // mặc định disable nút Lưu

                    if (data.status === "not_found") {
                        deviceInfoDiv.innerHTML = `<p class="text-red-600">${data.message}</p>`;
                    } else if (data.status === "warranty_exists") {
                        deviceInfoDiv.innerHTML = `<p class="text-red-600">${data.message}</p>`;
                    } else if (data.status === "warranty_available") {
                        deviceInfoDiv.innerHTML = `<p class="text-green-600">${data.message}</p>`;
                        btnWrapper.innerHTML = `
                        <a href="{{ route('admin.warranty_tickets.create') }}?service_tag=${serviceTag}" 
                           class="btn btn-primary mt-2">
                           Tạo phiếu bảo hành
                        </a>`;
                    } else if (data.status === "repair_exists") {
                        deviceInfoDiv.innerHTML = `<p class="text-red-600">${data.message}</p>`;
                    } else if (data.status === "repair_available") {
                        deviceInfoDiv.innerHTML = `<p class="text-orange-600">${data.message}</p>`;
                        submitBtn.disabled = false; // Cho phép lưu
                    }
                })
                .catch(error => {
                    console.error("Lỗi khi gọi API:", error);
                    deviceInfoDiv.style.display = "block";
                    deviceInfoDiv.innerHTML = `<p class="text-red-600">Lỗi khi kiểm tra Service Tag</p>`;
                    btnWrapper.innerHTML = "";
                    submitBtn.disabled = true;
                });
        }

        // Khi nhấn nút xác nhận
        btnCheckServiceTag.addEventListener("click", function() {
            const serviceTag = serviceTagInput.value.trim();
            if (serviceTag) {
                checkServiceTag(serviceTag);
            }
        });

        // Khi blur khỏi ô nhập service tag
        serviceTagInput.addEventListener("blur", function() {
            const serviceTag = serviceTagInput.value.trim();
            if (serviceTag) {
                checkServiceTag(serviceTag);
            }
        });
    });



    // Thêm dòng
    document.getElementById('addRow').addEventListener('click', function() {
        let tableBody = document.querySelector('#repairTable tbody');
        let newRow = document.createElement('tr');
        newRow.innerHTML = `
<td><input type="text" name="repairs[${rowIndex}][description]" class="form-control" required></td>
<td><input type="number" name="repairs[${rowIndex}][cost]" class="form-control cost-input" value="0" required></td>
<td><button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button></td>
`;
        tableBody.appendChild(newRow);
        rowIndex++;
    });

    // Xóa dòng
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            updateTotal();
        }
    });

    // Tính tổng chi phí
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('cost-input')) {
            updateTotal();
        }
    });

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.cost-input').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('totalCost').value = total.toFixed(2);
        document.getElementById('totalCostDisplay').value = total.toLocaleString('vi-VN');
    }
</script>
@endsection
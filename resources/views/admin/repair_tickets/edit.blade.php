@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Chỉnh sửa Phiếu Sửa Chữa</h2>

    <form action="{{ route('admin.repair_tickets.update', $repair_ticket->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Thông tin khách hàng --}}
        <div class="mb-3">
            <label class="form-label">Họ tên khách hàng</label>
            <input type="text" name="customer_name" class="form-control" value="{{ $repair_ticket->customer_name }}" required>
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
            <input type="text" name="address" class="form-control" value="{{ $repair_ticket->address }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $repair_ticket->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Service Tag</label>
            <input type="text" name="service_tag" class="form-control" value="{{ $repair_ticket->service_tag }}" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên kỹ thuật viên</label>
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
                @foreach($repairs as $index => $repair)
                <tr>
                    <td>
                        <input type="text" name="repairs[{{ $index }}][description]" class="form-control"
                            value="{{ is_array($repair) ? $repair['description'] : $repair->description }}" required>
                    </td>
                    <td>
                        <input type="number" name="repairs[{{ $index }}][cost]" class="form-control cost-input"
                            value="{{ is_array($repair) ? $repair['cost'] : $repair->cost }}" required>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button type="button" id="addRow" class="btn btn-secondary btn-sm">+ Thêm dòng</button>

        {{-- Tổng chi phí --}}
        <div class="mt-3">
            <label class="form-label"><strong>Tổng chi phí:</strong></label>
            <input type="hidden" id="totalCost" name="total_cost" value="{{ $repair_ticket->total_cost }}">
            <input type="text" id="totalCostDisplay" class="form-control" value="{{ number_format($repair_ticket->total_cost, 0, ',', '.') }}" readonly>
        </div>

        {{-- Trạng thái --}}
        <div class="mb-3 mt-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-control">
                <option value="Chờ Xử Lý" {{ $repair_ticket->status == 'Chờ Xử Lý' ? 'selected' : '' }}>Chờ Xử Lý</option>
                <option value="Đang Xử Lý" {{ $repair_ticket->status == 'Đang Xử Lý' ? 'selected' : '' }}>Đang Xử Lý</option>
                <option value="Hoàn Thành" {{ $repair_ticket->status == 'Hoàn Thành' ? 'selected' : '' }}>Hoàn Thành</option>
                <option value="Đã Huỷ" {{ $repair_ticket->status == 'Đã Huỷ' ? 'selected' : '' }}>Đã Huỷ</option>
                <option value="Đã Thanh Toán" {{ $repair_ticket->status == 'Đã Thanh Toán' ? 'selected' : '' }}>Đã Thanh Toán</option>
                <option value="Chưa Thanh Toán" {{ $repair_ticket->status == 'Chưa Thanh Toán' ? 'selected' : '' }}>Đã Xử Lý, Chưa Thanh Toán</option>
                <option value="Chờ Kiểm Tra Thanh Toán" {{ $repair_ticket->status == 'Chờ Kiểm Tra Thanh Toán' ? 'selected' : '' }}>
                    Chờ Kiểm Tra Thanh Toán
                </option>
            </select>
        </div>


        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('admin.repair_tickets.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

{{-- Script tính tổng chi phí --}}
<script>
    let rowIndex = 1;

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

    // Tính tổng chi phí khi nhập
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
        // giá trị thô để lưu DB
        document.getElementById('totalCost').value = total.toFixed(2);
        // giá trị hiển thị
        document.getElementById('totalCostDisplay').value = total.toLocaleString('vi-VN');
    }
</script>
@endsection
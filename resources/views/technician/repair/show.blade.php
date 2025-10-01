@extends('layouts.technician')

@section('title', 'Chi tiết Phiếu Sửa Chữa')

@section('content')
<div class="container">
    <h3 class="mb-4">Chi tiết Phiếu Sửa Chữa</h3>

    <table class="table table-bordered">
        <tr>
            <th>Service Tag</th>
            <td>{{ $repair->service_tag }}</td>
        </tr>
        <tr>
            <th>Tên Sản Phẩm</th>
            <td>{{ $repair->laptop->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Khách hàng</th>
            <td>{{ $repair->customer_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Số điện thoại</th>
            <td>{{ $repair->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Địa chỉ</th>
            <td>{{ $repair->address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $repair->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Mô tả lỗi</th>
            <td>
                @if($repair->description)
                <ul>
                    @foreach(json_decode($repair->description, true) as $item)
                    <li>{{ $item['description'] }} - {{ number_format($item['cost'], 0, ',', '.') }} đ</li>
                    @endforeach
                </ul>
                @else
                -
                @endif
            </td>
        </tr>
        <tr>
            <th>Chi phí tạm tính</th>
            <td>{{ number_format($repair->cost, 0, ',', '.') }} đ</td>
        </tr>
        <tr>
            <th>Tổng chi phí</th>
            <td>{{ number_format($repair->total_cost, 0, ',', '.') }} đ</td>
        </tr>
        <tr>
            <th>Trạng thái</th>
            <td><span id="status-badge" class="badge bg-primary">{{ $repair->status }}</span></td>
        </tr>
        <tr>
            <th>Kỹ thuật viên phụ trách</th>
            <td>{{ $repair->technician->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Người lập</th>
            <td>{{ $repair->creator->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Ngày tạo</th>
            <td>{{ $repair->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <div class="d-flex gap-2 mt-3">
        @foreach(['Chờ Xử Lý' => 'secondary', 'Đang Xử Lý' => 'warning', 'Hoàn Thành' => 'success'] as $status => $color)
        <button class="btn btn-{{ $color }} update-status" data-status="{{ $status }}">
            {{ $status }}
        </button>
        @endforeach
    </div>
    <a href="{{ route('technician.dashboard') }}" class="btn btn-secondary mt-3">⬅ Quay lại</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".update-status").forEach(btn => {
            btn.addEventListener("click", () => {
                const status = btn.dataset.status;

                fetch("{{ route('technician.repair.updateStatus', $repair->id) }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const badge = document.getElementById("status-badge");
                            badge.textContent = status;
                            badge.className = "badge bg-" + ({
                                "Chờ Xử Lý": "secondary",
                                "Đang Xử Lý": "warning",
                                "Hoàn Thành": "success",
                                "Đã Huỷ": "danger"
                            } [status] || "dark");

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    })
                    .catch(err => console.error(err));
            });
        });
    });
</script>
@endsection
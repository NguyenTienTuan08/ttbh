@extends('layouts.technician')

@section('title', 'Chi tiết Phiếu Bảo Hành')

@section('content')
<div class="container">
    <h3 class="mb-4">Chi tiết Phiếu Bảo Hành</h3>

    <table class="table table-bordered">
        <tr>
            <th>Service Tag</th>
            <td>{{ $warranty->service_tag }}</td>
        </tr>
        <tr>
            <th>Tên sản phẩm</th>
            <td>{{ $warranty->laptop->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Thời hạn BH</th>
            <td>{{ $warranty->laptop->warranty_start ?? '?' }} → {{ $warranty->laptop->warranty_end ?? '?' }}</td>
        </tr>
        <tr>
            <th>Khách hàng</th>
            <td>{{ $warranty->customer_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Số điện thoại</th>
            <td>{{ $warranty->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $warranty->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Mô tả lỗi</th>
            <td>{{ $warranty->description ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kỹ thuật viên phụ trách</th>
            <td>{{ $warranty->technician->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Người lập</th>
            <td>{{ $warranty->creator->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Trạng thái</th>
            <td>
                <span id="status-badge" class="badge bg-primary">{{ $warranty->status }}</span>
            </td>
        </tr>
        <tr>
            <th>Ngày tạo</th>
            <td>{{ $warranty->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    {{-- 4 nút cập nhật trạng thái --}}
    <div class="d-flex gap-2 mt-3">
        @foreach(['Chờ Xử Lý' => 'secondary', 'Đang Xử Lý' => 'warning', 'Hoàn Thành' => 'success'] as $status => $color)
        <button class="btn btn-{{ $color }} update-status" data-status="{{ $status }}">
            {{ $status }}
        </button>
        @endforeach
    </div>

    <a href="{{ route('technician.dashboard') }}" class="btn btn-secondary mt-3">⬅ Quay lại</a>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".update-status").forEach(btn => {
            btn.addEventListener("click", () => {
                const status = btn.dataset.status;

                fetch("{{ route('technician.warranty.updateStatus', $warranty->id) }}", {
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
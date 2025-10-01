@extends('layouts.customer')

@section('content')
<div class="container">
    <h2 class="mb-4">📌 Trang khách hàng</h2>

    {{-- 🔍 Kiểm tra Service Tag --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">🔍 Kiểm tra Service Tag</div>
        <div class="card-body">
            <form id="checkServiceTagForm">
                <div class="input-group">
                    <input type="text" name="service_tag" id="service_tag" class="form-control"
                        placeholder="Nhập Service Tag (7 ký tự)">
                    <button type="button" id="btnCheck" class="btn btn-success">Kiểm tra</button>
                </div>
            </form>
            <div id="check_result" class="mt-3"></div>
        </div>
    </div>

    {{-- 📄 Danh sách phiếu --}}
    <div class="card">
        <div class="card-header bg-info text-white">📄 Đơn phiếu của bạn</div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#warranty">Phiếu bảo hành</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#repair">Phiếu sửa chữa</a>
                </li>
            </ul>

            <div class="tab-content mt-3">
                {{-- Phiếu bảo hành --}}
                <div class="tab-pane fade show active" id="warranty">
                    @if($warranties->isEmpty())
                    <p>⚠ Chưa có phiếu bảo hành nào.</p>
                    @else
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Service Tag</th>
                                <th>Tên máy</th>
                                <th>Thời hạn BH</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($warranties as $ticket)
                            <tr>
                                <td>#{{ $ticket->id }}</td>
                                <td>
                                    <a href="{{ route('customer.warranty.show', $ticket->id) }}" class="text-primary">
                                        {{ $ticket->service_tag }}
                                    </a>
                                </td>
                                <td>{{ $ticket->laptop->name ?? 'N/A' }}</td>
                                <td>{{ $ticket->laptop->warranty_end ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge 
                                    @if($ticket->status=='Đang xử lý') bg-warning 
                                    @elseif($ticket->status=='Hoàn thành') bg-success 
                                    @else bg-secondary @endif">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>

                {{-- Phiếu sửa chữa --}}
                <div class="tab-pane fade" id="repair">
                    @if($repairs->isEmpty())
                    <p>⚠ Chưa có phiếu sửa chữa nào.</p>
                    @else
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-info">
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Service Tag</th>
                                <th>Tên máy</th>
                                <th>Lỗi</th>
                                <th>Chi phí</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($repairs as $ticket)
                            <tr>
                                <td>#{{ $ticket->id }}</td>
                                <td>
                                    <a href="{{ route('customer.repair.show', $ticket->id) }}" class="text-primary">
                                        {{ $ticket->service_tag }}
                                    </a>
                                </td>
                                <td>{{ $ticket->laptop->name ?? 'N/A' }}</td>
                                <td>
                                    @php
                                    $items = is_string($ticket->description) ? json_decode($ticket->description, true) : $ticket->description;
                                    @endphp

                                    @if (!empty($items))
                                    <ul class="mb-0">
                                        @foreach ($items as $item)
                                        <li>{{ $item['description'] ?? '' }}</li>
                                        @endforeach
                                    </ul>
                                    @else
                                    —
                                    @endif
                                </td>
                                <td>{{ number_format($ticket->total_cost, 0, ',', '.') }} VNĐ</td>
                                <td>
                                    <span class="badge 
                                    @if($ticket->status=='Đang sửa') bg-warning 
                                    @elseif($ticket->status=='Hoàn thành') bg-success 
                                    @else bg-secondary @endif">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

{{-- AJAX check Service Tag --}}
<script>
    document.getElementById('btnCheck').addEventListener('click', function() {
        let serviceTag = document.getElementById('service_tag').value.trim();
        let resultBox = document.getElementById('check_result');
        resultBox.innerHTML = "";

        if (serviceTag.length !== 7) {
            resultBox.innerHTML = "<div class='alert alert-danger'>❌ Service Tag phải đủ 7 ký tự!</div>";
            return;
        }

        fetch(`/customer/check-service-tag?service_tag=${serviceTag}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'error') {
                    resultBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                } else {
                    let info = `
        <div class="alert ${data.status === 'warranty' ? 'alert-success' : 'alert-warning'}">
            <strong>${data.message}</strong>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <p><b>📌 Thông Tin Sản Phẩm</b></p>
                <p><b>Tên máy:</b> ${data.laptop.name}</p>
                <p><b>Service Tag:</b> ${data.laptop.service_tag}</p>
                <p><b>Cấu hình:</b> ${data.laptop.cauhinh}</p>
                <p><b>Bảo hành đến:</b> ${data.laptop.warranty_end}</p>
            </div>
        </div>
    `;
                    resultBox.innerHTML = info;
                }
            })
            .catch(() => {
                resultBox.innerHTML = "<div class='alert alert-danger'>Lỗi kết nối!</div>";
            });
    });
</script>
@endsection
@extends('layouts.customer')

@section('title', 'Chi tiết Phiếu Sửa Chữa')

@section('content')
<div class="container">
    <h2 class="mb-4">🛠 Chi tiết Phiếu Sửa Chữa</h2>

    <div class="card shadow">
        <div class="card-body">
            {{-- Thông tin khách hàng --}}
            <h5 class="card-title">👤 Thông tin khách hàng</h5>
            <p><b>Họ tên:</b> {{ $ticket->customer_name }}</p>
            <p><b>Số điện thoại:</b> {{ $ticket->phone }}</p>
            <p><b>Email:</b> {{ $ticket->email }}</p>
            <p><b>Địa chỉ:</b> {{ $ticket->address }}</p>

            <hr>

            {{-- Thông tin thiết bị --}}
            <h5 class="card-title">💻 Thông tin thiết bị</h5>
            <p><b>Service Tag:</b> {{ $ticket->service_tag }}</p>
            <p><b>Tên sản phẩm:</b>{{ $ticket->laptop->name ?? '' }}</p>
            <p><b>Kỹ thuật viên:</b> {{ $ticket->technician->name ?? 'N/A' }}</p>
            <p><b>Trạng thái:</b>
                <span class="badge 
                    @if($ticket->status == 'Chờ Xử Lý') bg-warning
                    @elseif($ticket->status == 'Đang Xử Lý') bg-info
                    @elseif($ticket->status == 'Hoàn Thành') bg-success
                    @elseif($ticket->status == 'Đã Huỷ') bg-danger
                    @elseif($ticket->status == 'Đã Thanh Toán') bg-success
                    @elseif($ticket->status == 'Chưa Thanh Toán') bg-primary
                    @elseif($ticket->status == 'Chờ Kiểm Tra Thanh Toán') bg-dark
                    @endif">
                    {{ $ticket->status }}
                </span>
            </p>

            <h5>Mô tả lỗi:</h5>
            @if($ticket->description)
            @php
            $errors = json_decode($ticket->description, true);
            @endphp
            <ul>
                @foreach($errors as $err)
                <li>{{ $err['description'] }} - <b>{{ number_format($err['cost'], 0, ',', '.') }} đ</b></li>
                @endforeach
            </ul>
            @else
            <p>—</p>
            @endif
            <p><b>Chi phí sửa chữa:</b> {{ number_format($ticket->cost, 0, ',', '.') }} đ</p>
            <p><b>Ngày tạo:</b> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    {{-- Chức năng thanh toán chỉ hiển thị khi Chưa Thanh Toán --}}
    @if($ticket->status === 'Chưa Thanh Toán')
    <div class="mt-4">
        {{-- Thanh toán tiền mặt --}}
        <form action="{{ route('customer.repair.payCash', $ticket->id) }}" method="POST" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-success">💵 Thanh Toán Tiền Mặt</button>
        </form>

        {{-- Thanh toán chuyển khoản --}}
        <button type="button" class="btn btn-primary ms-2" onclick="showTransfer()">🏦 Thanh Toán Chuyển Khoản</button>
    </div>

    {{-- Khối hiển thị QR khi chọn chuyển khoản --}}
    <div id="transferBox" class="mt-4" style="display:none;">
        <h5>Quét mã QR để thanh toán (Bấm Ảnh Hiển Thị Rõ Hơn)</h5>
        <img
            src="{{ asset('MaQR.png') }}"
            alt="QR Code Thanh Toán"
            style="max-width:300px; cursor: pointer;"
            onclick="openModal(this.src)">
        <form action="{{ route('customer.repair.payTransfer', $ticket->id) }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-warning">✅ Tôi Đã Chuyển Khoản</button>
        </form>
    </div>

    {{-- Modal để phóng to QR --}}
    <div id="qrModal" style="display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; background-color: rgba(0,0,0,0.8); text-align:center;">
        <span style="position:absolute; top:20px; right:30px; font-size:40px; color:white; cursor:pointer;" onclick="closeModal()">&times;</span>
        <img id="modalImg" src="" style="max-width:90%; max-height:90%; margin-top:5%;">
    </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
        <button onclick="window.print()" class="btn btn-outline-dark">🖨 In phiếu</button>
    </div>
</div>

<script>
    function showTransfer() {
        document.getElementById('transferBox').style.display = 'block';
    }

    function showTransfer() {
        document.getElementById('transferBox').style.display = 'block';
    }

    function openModal(src) {
        document.getElementById('qrModal').style.display = 'block';
        document.getElementById('modalImg').src = src;
    }

    function closeModal() {
        document.getElementById('qrModal').style.display = 'none';
    }
</script>
@endsection
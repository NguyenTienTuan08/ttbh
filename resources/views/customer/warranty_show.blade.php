@extends('layouts.customer')

@section('title', 'Chi tiết Phiếu Bảo Hành')

@section('content')
<div class="container">
    <h2 class="mb-4">📋 Chi tiết Phiếu Bảo Hành</h2>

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
            <p><b>Kỹ thuật viên:</b> {{ $ticket->technician->name ?? 'N/A' }}</p>
            <p><b>Trạng thái:</b>
                <span class="badge 
                    @if($ticket->status == 'Chờ Xử Lý') bg-warning
                    @elseif($ticket->status == 'Đang Xử Lý') bg-info
                    @elseif($ticket->status == 'Hoàn Thành') bg-success
                    @elseif($ticket->status == 'Đã Huỷ') bg-danger
                    @elseif($ticket->status == 'Đã Trả Máy') bg-primary
                    @elseif($ticket->status == 'Chưa Trả Máy') bg-secondary
                    @endif">
                    {{ $ticket->status }}
                </span>
            </p>

            {{-- Mô tả lỗi --}}
            <p><b>Mô tả:</b> {{ $ticket->description ?? '—' }}</p>

            <p><b>Ngày tạo:</b> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 In phiếu</button>
    </div>
</div>
@endsection
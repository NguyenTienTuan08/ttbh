@extends('layouts.member')

@section('title', 'Chi tiết Phiếu Bảo Hành')

@section('content')
<div class="container">
    <h2 class="mb-4">📄 Chi tiết Phiếu Bảo Hành</h2>

    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Thông tin khách hàng</h5>
            <p><b>Họ tên:</b> {{ $warranty->customer_name }}</p>
            <p><b>Số điện thoại:</b> {{ $warranty->phone }}</p>
            <p><b>Email:</b> {{ $warranty->email }}</p>
            <p><b>Địa chỉ:</b> {{ $warranty->address }}</p>

            <hr>

            <h5 class="card-title">Thông tin thiết bị</h5>
            <p><b>Service Tag:</b> {{ $warranty->service_tag }}</p>
            <p><b>Tên sản phẩm:</b> {{ $warranty->laptop->name ?? '' }}</p>
            <p><b>Kỹ thuật viên:</b> {{ $warranty->technician->name ?? 'N/A' }}</p>
            <p><b>Trạng thái:</b> <span class="badge bg-info">{{ $warranty->status }}</span></p>
            <p><b>Mô tả:</b> {{ $warranty->description }}</p>
            <p><b>Ngày tạo:</b> {{ $warranty->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 In phiếu</button>

        {{-- Khi trạng thái là Hoàn Thành => hiện cả 2 nút --}}
        @if($warranty->status == 'Hoàn Thành')
        <form action="{{ route('member.warranty.updateStatus', $warranty->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Chưa Trả Máy">
            <button type="submit" class="btn btn-warning">📌 Đã Xử Lý, Chưa Trả Máy</button>
        </form>

        <form action="{{ route('member.warranty.updateStatus', $warranty->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Đã Trả Máy">
            <button type="submit" class="btn btn-success">✅ Đã Trả Máy</button>
        </form>
        @endif

        {{-- Khi phiếu đã trả máy => chỉ hiện nút "Chưa Trả Máy" --}}
        @if($warranty->status == 'Đã Trả Máy')
        <form action="{{ route('member.warranty.updateStatus', $warranty->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Chưa Trả Máy">
            <button type="submit" class="btn btn-warning">📌 Đã Xử Lý, Chưa Trả Máy</button>
        </form>
        @endif

        {{-- Khi phiếu đang ở "Chưa Trả Máy" => chỉ hiện nút "Đã Trả Máy" --}}
        @if($warranty->status == 'Chưa Trả Máy')
        <form action="{{ route('member.warranty.updateStatus', $warranty->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Đã Trả Máy">
            <button type="submit" class="btn btn-success">✅ Đã Trả Máy</button>
        </form>
        @endif
    </div>
</div>
@endsection
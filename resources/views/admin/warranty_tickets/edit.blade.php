@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Sửa Phiếu Bảo Hành</h2>

    <form action="{{ route('admin.warranty_tickets.update', $warranty_ticket->id) }}" method="POST">
        @csrf
        @method('PUT')
        {{-- Người lập phiếu --}}
        <div class="mb-3">
            <label class="form-label">Người lập phiếu</label>
            <input type="text" class="form-control" value="{{ auth()->user()->name ?? '' }}" readonly>
            <input type="hidden" name="created_by" value="{{ auth()->id() }}">
        </div>
        <div class="mb-3">
            <label>Họ tên khách hàng</label>
            <input type="text" name="customer_name" class="form-control" value="{{ $warranty_ticket->customer_name }}" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                value="{{ old('phone', $warranty_ticket->phone) }}" required>
            @error('phone')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="{{ $warranty_ticket->address }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $warranty_ticket->email }}">
        </div>

        <div class="mb-3">
            <label>Service Tag</label>
            <input type="text" name="service_tag" class="form-control" value="{{ $warranty_ticket->service_tag }}" readonly>
        </div>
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
            <textarea name="description" class="form-control">{{ $warranty_ticket->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-select">
                <option value="Chờ Xử Lý" {{ $warranty_ticket->status == 'Chờ Xử Lý' ? 'selected' : '' }}>Chờ Xử Lý</option>
                <option value="Đang Xử Lý" {{ $warranty_ticket->status == 'Đang Xử Lý' ? 'selected' : '' }}>Đang Xử Lý</option>
                <option value="Hoàn Thành" {{ $warranty_ticket->status == 'Hoàn Thành' ? 'selected' : '' }}>Hoàn Thành</option>
                <option value="Đã Huỷ" {{ $warranty_ticket->status == 'Đã Huỷ' ? 'selected' : '' }}>Đã Huỷ</option>
                <option value="Đã Trả Máy" {{ $warranty_ticket->status == 'Đã Trả Máy' ? 'selected' : '' }}>Đã Trả Máy</option>
                <option value="Chưa Trả Máy" {{ $warranty_ticket->status == 'Chưa Trả Máy' ? 'selected' : '' }}>Chưa Trả Máy</option>
            </select>
        </div>


        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('admin.warranty_tickets.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
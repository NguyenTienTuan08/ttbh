@extends('layouts.member')

@section('title', 'Chi tiết Phiếu Sửa Chữa')

@section('content')
<div class="container">
    <h2 class="mb-4">🛠 Chi tiết Phiếu Sửa Chữa</h2>

    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Thông tin khách hàng</h5>
            <p><b>Họ tên:</b> {{ $repair->customer_name }}</p>
            <p><b>Số điện thoại:</b> {{ $repair->phone }}</p>
            <p><b>Email:</b> {{ $repair->email }}</p>
            <p><b>Địa chỉ:</b> {{ $repair->address }}</p>

            <hr>

            <h5 class="card-title">Thông tin thiết bị</h5>
            <p><b>Service Tag:</b> {{ $repair->service_tag }}</p>
            <p><b>Tên Sản Phẩm:</b> {{ $repair->laptop->name ?? '' }}</p>
            <p><b>Kỹ thuật viên:</b> {{ $repair->technician->name ?? 'N/A' }}</p>
            <p><b>Trạng thái:</b>
                <span class="badge 
                    @if($repair->status == 'Hoàn Thành') bg-primary
                    @elseif($repair->status == 'Đã Thanh Toán') bg-success
                    @elseif($repair->status == 'Chưa Thanh Toán') bg-warning
                    @elseif($repair->status == 'Đang Xử Lý') bg-info
                    @elseif($repair->status == 'Đã Huỷ') bg-danger
                    @else bg-secondary
                    @endif">
                    {{-- Hiển thị text đẹp hơn nếu là Chưa Thanh Toán --}}
                    {{ $repair->status == 'Chưa Thanh Toán' ? 'Đã Xử Lý, Chưa Thanh Toán' : $repair->status }}
                </span>
            </p>

            <p><b>Ngày tạo:</b> {{ $repair->created_at->format('d/m/Y H:i') }}</p>

            <hr>

            <h5 class="card-title">Chi tiết sửa chữa</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Mô tả</th>
                        <th>Chi phí (VNĐ)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(json_decode($repair->description, true) as $item)
                    <tr>
                        <td>{{ $item['description'] }}</td>
                        <td>{{ number_format($item['cost'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-end">Tổng cộng</th>
                        <th>{{ number_format($repair->total_cost, 0, ',', '.') }} VNĐ</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">⬅ Quay lại</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 In phiếu</button>

        {{-- Khi phiếu Hoàn Thành hoặc Chờ Kiểm Tra Thanh Toán => hiện cả 2 nút --}}
        @if($repair->status == 'Hoàn Thành' || $repair->status == 'Chờ Kiểm Tra Thanh Toán')
        <form action="{{ route('member.repair.updateStatus', $repair->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Chưa Thanh Toán">
            <button type="submit" class="btn btn-warning">📌 Đã Xử Lý, Chưa Thanh Toán</button>
        </form>

        <form action="{{ route('member.repair.updateStatus', $repair->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Đã Thanh Toán">
            <button type="submit" class="btn btn-success">💵 Đã Thanh Toán</button>
        </form>
        @endif

        {{-- Khi phiếu đã thanh toán => chỉ hiện nút "Chưa Thanh Toán" --}}
        @if($repair->status == 'Đã Thanh Toán')
        <form action="{{ route('member.repair.updateStatus', $repair->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Chưa Thanh Toán">
            <button type="submit" class="btn btn-warning">📌 Đã Xử Lý, Chưa Thanh Toán</button>
        </form>
        @endif

        {{-- Khi phiếu đang ở "Chưa Thanh Toán" => chỉ hiện nút "Đã Thanh Toán" --}}
        @if($repair->status == 'Chưa Thanh Toán')
        <form action="{{ route('member.repair.updateStatus', $repair->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Đã Thanh Toán">
            <button type="submit" class="btn btn-success">💵 Đã Thanh Toán</button>
        </form>
        @endif

    </div>

</div>
@endsection
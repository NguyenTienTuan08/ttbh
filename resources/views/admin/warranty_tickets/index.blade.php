@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-receipt"></i> Quản lý Phiếu Bảo Hành</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.warranty_tickets.create') }}" class="btn btn-success mb-3">+ Thêm phiếu bảo hành</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Người Lập Phiếu</th>
                <th>Khách hàng</th>
                <th>SĐT</th>
                <th>Email</th>
                <th>Tên Sản Phẩm</th>
                <th>Mô tả</th>
                <th>Kỹ Thuật Viên</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->creator->name ?? '—' }}</td>
                <td>{{ $ticket->customer_name }}</td>
                <td>{{ $ticket->phone }}</td>
                <td>{{ $ticket->email }}</td>
                <td>{{ $ticket->service_tag }} - {{ $ticket->laptop->name ?? '' }}</td>
                <td>{{ $ticket->description }}</td>
                <td>{{ $ticket->technician->name ?? '—' }}</td>
                <td>
                    <span class="badge 
                        @if($ticket->status == 'Chờ Xử Lý') bg-warning 
                        @elseif($ticket->status == 'Đang Xử Lý') bg-info 
                        @elseif($ticket->status == 'Hoàn Thành') bg-success 
                        @elseif($ticket->status == 'Đã Huỷ') bg-danger 
                        @elseif($ticket->status == 'Đã Thanh Toán') bg-success 
                        @elseif($ticket->status == 'Chưa Thanh Toán') bg-warning 
                        @elseif($ticket->status == 'Đã Trả Máy') bg-primary 
                        @elseif($ticket->status == 'Chưa Trả Máy') bg-secondary 
                        @endif">
                        {{ $ticket->status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.warranty_tickets.edit', $ticket->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('admin.warranty_tickets.destroy', $ticket->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Xoá phiếu này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Xoá</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $tickets->links() }}
</div>
@endsection
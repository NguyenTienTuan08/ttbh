@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Danh Sách Phiếu Sửa Chữa</h2>

    {{-- Hiển thị thông báo thành công --}}
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.repair_tickets.create') }}" class="btn btn-primary mb-3">+ Tạo Phiếu Sửa Chữa</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Service Tag</th>
                <th>Mô tả chi tiết</th>
                <th>Chi phí sửa</th>
                <th>Tổng chi phí</th>
                <th>Kỹ thuật viên</th>
                <th>Người lập phiếu</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->customer_name }}</td>
                <td>{{ $ticket->service_tag }}</td>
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

                <td>
                    @if (!empty($items))
                    <ul class="mb-0">
                        @foreach ($items as $item)
                        <li>{{ number_format($item['cost'] ?? 0, 0, ',', '.') }} {{ $ticket->currency }}</li>
                        @endforeach
                    </ul>
                    @else
                    0 {{ $ticket->currency }}
                    @endif
                </td>

                <td>{{ number_format($ticket->total_cost, 0, ',', '.') }} {{ $ticket->currency }}</td>

                {{-- Kỹ thuật viên --}}
                <td>{{ $ticket->technician->name ?? '—' }}</td>

                {{-- Người lập phiếu --}}
                <td>{{ $ticket->creator->name ?? '—' }}</td>

                <td>
                    <span class="badge 
                        @if($ticket->status == 'Chờ Xử Lý') bg-warning
                        @elseif($ticket->status == 'Đang Xử Lý') bg-info
                        @elseif($ticket->status == 'Hoàn Thành') bg-success
                        @elseif($ticket->status == 'Đã Huỷ') bg-danger
                        @elseif($ticket->status == 'Đã Thanh Toán') bg-success
                        @elseif($ticket->status == 'Chưa Thanh Toán') bg-info
                        @elseif($ticket->status == 'Đã Trả Máy') bg-primary
                        @elseif($ticket->status == 'Chưa Trả Máy') bg-secondary
                        @elseif($ticket->status == 'Chờ Kiểm Tra Thanh Toán') bg-dark
                        @endif">
                        {{-- Nếu là Chưa Thanh Toán thì đổi text hiển thị --}}
                        {{ $ticket->status == 'Chưa Thanh Toán' ? 'Đã Xử Lý, Chưa Thanh Toán' : $ticket->status }}
                    </span>
                </td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.repair_tickets.edit', $ticket->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('admin.repair_tickets.destroy', $ticket->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xoá?')">Xoá</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center">Chưa có phiếu sửa chữa nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Phân trang --}}
    <div>
        {{ $tickets->links() }}
    </div>
</div>
@endsection
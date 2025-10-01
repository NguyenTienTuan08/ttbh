@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-laptop"></i> Quản lý Sản Phẩm Dell</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.laptops.create') }}" class="btn btn-success mb-3">+ Thêm Sản Phẩm</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Service Tag</th>
                <th>Tên Sản Phẩm</th>
                <th>Cấu hình</th>
                <th>Ngày bảo hành</th>
                <th>Hết bảo hành</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laptops as $laptop)
            <tr>
                <td>{{ $laptop->service_tag }}</td>
                <td>{{ $laptop->name }}</td>
                <td>{{ $laptop->cauhinh }}</td>
                <td>{{ $laptop->warranty_start }}</td>
                <td>{{ $laptop->warranty_end }}</td>
                <td>
                    <a href="{{ route('admin.laptops.edit', $laptop->service_tag) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('admin.laptops.destroy', $laptop->service_tag) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
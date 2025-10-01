@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Thêm Máy</h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.laptops.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Service Tag</label>
            <input type="text" name="service_tag" class="form-control" value="{{ old('service_tag') }}" maxlength="7" required>
            <small class="text-muted">Chỉ cho phép 7 ký tự (A-Z, a-z, 0-9)</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Tên Sản Phẩm</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cấu hình</label>
            <input type="text" name="cauhinh" class="form-control" value="{{ old('cauhinh') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày bảo hành</label>
            <input type="date" name="warranty_start" class="form-control" value="{{ old('warranty_start') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Hết bảo hành</label>
            <input type="date" name="warranty_end" class="form-control" value="{{ old('warranty_end') }}">
        </div>

        <button type="submit" class="btn btn-success">Thêm mới</button>
        <a href="{{ route('admin.laptops.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Chỉnh sửa Laptop: {{ $laptop->service_tag }}</h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.laptops.update', $laptop->service_tag) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Service Tag</label>
            <input type="text" class="form-control" value="{{ $laptop->service_tag }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Tên Laptop</label>
            <input type="text" name="name" class="form-control" value="{{ $laptop->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cấu hình</label>
            <input type="text" name="cauhinh" class="form-control" value="{{ $laptop->cauhinh }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày bảo hành</label>
            <input type="date" name="warranty_start" class="form-control" value="{{ $laptop->warranty_start }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Hết bảo hành</label>
            <input type="date" name="warranty_end" class="form-control" value="{{ $laptop->warranty_end }}">
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('admin.laptops.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
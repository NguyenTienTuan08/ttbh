@extends('layouts.member')

@section('title','Kiểm tra Service Tag')

@section('content')
<h2 class="mb-4">🔍 Kiểm Tra Service Tag</h2>

<form action="{{ route('member.service_tag.check') }}" method="POST" id="checkForm" class="mb-4">
    @csrf
    <div class="input-group">
        <input type="text" name="service_tag" class="form-control" placeholder="Nhập Service Tag (7 ký tự)" required>
        <button type="submit" class="btn btn-primary">Kiểm Tra</button>
    </div>
</form>

<div id="result"></div>

<script>
    document.getElementById('checkForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let form = this;
        let data = new FormData(form);

        fetch(form.action, {
                method: 'POST',
                body: data,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                let result = document.getElementById('result');

                if (data.status === 'error') {
                    result.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    return;
                }

                // Template thông tin laptop
                let laptopInfo = `
                <p><b>Tên máy:</b> ${data.laptop.name}</p>
                <p><b>Service Tag:</b> ${data.laptop.service_tag}</p>
                <p><b>Cấu hình:</b> ${data.laptop.cauhinh}</p>
                <p><b>Bảo hành:</b> 
                    <span class="badge bg-info">${data.laptop.warranty_start}</span> →
                    <span class="badge bg-info">${data.laptop.warranty_end}</span>
                </p>
            `;

                if (data.status === 'valid_no_ticket') {
                    // Máy còn bảo hành - chưa có phiếu
                    result.innerHTML = `
        <div class="card shadow-lg border-success">
            <div class="card-header bg-success text-white">Thông Tin Sản Phẩm</div>
            <div class="card-body">
                ${laptopInfo}
                <div class="alert alert-info">${data.message}</div>
                <a href="/member/warranty/create/${data.laptop.service_tag}" class="btn btn-success">📝 Tạo Phiếu Bảo Hành</a>
            </div>
        </div>
    `;
                } else if (data.status === 'valid_with_warranty_ticket') {
                    // Máy còn bảo hành - đã có phiếu bảo hành
                    result.innerHTML = `
        <div class="card shadow-lg border-warning">
            <div class="card-header bg-warning text-dark">Thông Tin Sản Phẩm</div>
            <div class="card-body">
                ${laptopInfo}
                <div class="alert alert-warning">${data.message}</div>
            </div>
        </div>
    `;
                } else if (data.status === 'valid_with_repair_ticket') {
                    // Máy còn bảo hành nhưng lại có phiếu sửa chữa
                    result.innerHTML = `
        <div class="card shadow-lg border-warning">
            <div class="card-header bg-warning text-dark">Thông Tin Laptop</div>
            <div class="card-body">
                ${laptopInfo}
                <div class="alert alert-warning">${data.message}</div>
            </div>
        </div>
    `;
                } else if (data.status === 'expired_no_ticket') {
                    // Máy hết bảo hành - chưa có phiếu
                    result.innerHTML = `
        <div class="card shadow-lg border-danger">
            <div class="card-header bg-danger text-white">Thông Tin Sản Phẩm</div>
            <div class="card-body">
                ${laptopInfo}
                <div class="alert alert-info">${data.message}</div>
                <a href="/member/repair/create/${data.laptop.service_tag}" class="btn btn-warning">🛠 Tạo Phiếu Sửa Chữa</a>
            </div>
        </div>
    `;
                } else if (data.status === 'expired_with_ticket') {
                    // Máy hết bảo hành - đã có phiếu sửa chữa
                    result.innerHTML = `
        <div class="card shadow-lg border-secondary">
            <div class="card-header bg-secondary text-white">Thông Tin Sản Phẩm</div>
            <div class="card-body">
                ${laptopInfo}
                <div class="alert alert-secondary">${data.message}</div>
            </div>
        </div>
    `;
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('result').innerHTML =
                    `<div class="alert alert-danger">❌ Lỗi khi kiểm tra Service Tag</div>`;
            });
    });
</script>
@endsection
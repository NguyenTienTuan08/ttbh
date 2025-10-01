@extends('layouts.member')

@section('title', 'Bảng điều khiển')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        Xin chào,
        <div class="dropdown d-inline">
            <a class="fw-bold text-decoration-none dropdown-toggle" href="#" role="button"
                id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu" aria-labelledby="userMenu">
                <li>
                    <a class="dropdown-item" href="{{ route('member.profile') }}">
                        👤 Hồ sơ tài khoản
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            🚪 Đăng xuất
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </h2>
</div>

<div class="row g-4">
    {{-- Bảng phiếu bảo hành --}}
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                📄 Phiếu Bảo Hành của bạn
            </div>
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Service Tag</th>
                            <th>Tên máy</th>
                            <th>Thời hạn BH</th>
                            <th>Trạng thái</th>
                            <th>Người lập</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warranties as $w)
                        <tr>
                            <td><a href="{{ route('member.warranty.show', $w->id) }}" class="text-decoration-none fw-bold">
                                    {{ $w->service_tag }}
                                </a></td>
                            <td>{{ $w->laptop->name ?? '-' }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $w->laptop->warranty_start ?? '?' }} → {{ $w->laptop->warranty_end ?? '?' }}
                                </small>
                            </td>
                            <td>
                                @php
                                $statusClass = match($w->status) {
                                'Hoàn Thành' => 'success',
                                'Đang Xử Lý' => 'warning',
                                'Chờ Xử Lý' => 'secondary',
                                'Đã Huỷ' => 'danger',
                                default => 'dark'
                                };
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ $w->status }}</span>
                            </td>
                            <td>{{ $w->creator->name ?? 'N/A' }}</td>
                            <td>{{ $w->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Chưa có phiếu bảo hành nào</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bảng phiếu sửa chữa --}}
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white">
                🛠 Phiếu Sửa Chữa của bạn
            </div>
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Service Tag</th>
                            <th>Khách hàng</th>
                            <th>Tổng chi phí</th>
                            <th>Trạng thái</th>
                            <th>Người lập</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($repairs as $r)
                        <tr>
                            <td><a href="{{ route('member.repair.show', $r->id) }}" class="text-decoration-none fw-bold">
                                    {{ $r->service_tag }}
                                </a></td>
                            <td>{{ $r->customer_name ?? '-' }}</td>
                            <td>{{ number_format($r->total_cost, 0, ',', '.') }} đ</td>
                            <td>
                                @php
                                $statusClass = match($r->status) {
                                'Hoàn Thành' => 'success',
                                'Đang Xử Lý' => 'warning',
                                'Chờ Xử Lý' => 'secondary',
                                'Đã Huỷ' => 'danger',
                                default => 'dark'
                                };
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ $r->status }}</span>
                            </td>
                            <td>{{ $r->creator->name ?? 'N/A' }}</td>
                            <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Chưa có phiếu sửa chữa nào</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
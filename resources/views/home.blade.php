@extends('layouts.home')

@section('title', 'Trang Chủ')

@section('content')
<!-- Hero Section -->
<section class="bg-light text-center py-5">
    <div class="container">
        <h1 class="fw-bold text-primary display-5 mb-3">💻 Trung Tâm Bảo Hành & Sửa Chữa</h1>
        <p class="text-muted mb-4">Chào mừng bạn đến với hệ thống quản lý bảo hành & sửa chữa laptop uy tín & chuyên nghiệp</p>
        <a href="#about" class="btn btn-primary btn-lg me-2">Tìm hiểu thêm</a>
    </div>
</section>

<!-- Service Slider Section -->
<!-- Service Slider Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-4 text-primary">🌟 Dịch Vụ Của Chúng Tôi</h2>
        <div id="serviceCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <!-- Service 1 -->
                <div class="carousel-item active">
                    <div class="card shadow border-0 text-center p-4 mx-auto" style="max-width: 600px;">
                        <img src="https://img.freepik.com/free-vector/technical-support-service_23-2148890148.jpg"
                            class="d-block mx-auto mb-3 rounded" alt="Bảo Hành" style="max-height: 220px;">
                        <h4 class="fw-bold">Bảo Hành Laptop & Máy Tính Bàn</h4>
                        <p class="text-muted">Dịch vụ bảo hành chính hãng, nhanh chóng, minh bạch.</p>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="carousel-item">
                    <div class="card shadow border-0 text-center p-4 mx-auto" style="max-width: 600px;">
                        <img src="https://img.freepik.com/free-vector/computer-repair-concept-illustration_114360-8197.jpg"
                            class="d-block mx-auto mb-3 rounded" alt="Sửa Chữa" style="max-height: 220px;">
                        <h4 class="fw-bold">Sửa Chữa Chuyên Nghiệp</h4>
                        <p class="text-muted">Khắc phục mọi sự cố phần cứng & phần mềm.</p>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="carousel-item">
                    <div class="card shadow border-0 text-center p-4 mx-auto" style="max-width: 600px;">
                        <img src="https://img.freepik.com/free-vector/computer-upgrade-concept-illustration_114360-8276.jpg"
                            class="d-block mx-auto mb-3 rounded" alt="Nâng Cấp" style="max-height: 220px;">
                        <h4 class="fw-bold">Nâng Cấp & Bảo Trì</h4>
                        <p class="text-muted">Nâng cấp RAM, SSD, vệ sinh máy định kỳ, tối ưu hiệu suất.</p>
                    </div>
                </div>

            </div>

            <!-- Carousel controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
            </button>
        </div>
    </div>
</section>


<!-- About Us Section -->
<section id="about" class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="https://img.freepik.com/free-vector/technical-support-illustration_23-2148890146.jpg"
                    alt="Về chúng tôi" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">ℹ️ Về Chúng Tôi</h3>
                <p class="text-muted">
                    Trung Tâm Bảo Hành & Sửa Chữa chuyên cung cấp dịch vụ sửa chữa, bảo hành laptop nhanh chóng và hiệu quả.
                    Với đội ngũ kỹ thuật viên giàu kinh nghiệm và trang thiết bị hiện đại, chúng tôi cam kết đem đến sự hài lòng tối đa cho khách hàng.
                </p>
                <ul class="list-unstyled">
                    <li>✅ Dịch vụ nhanh chóng</li>
                    <li>✅ Kỹ thuật viên chuyên nghiệp</li>
                    <li>✅ Bảo hành uy tín</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <!-- Contact Info -->
            <div class="col-md-6 mb-4">
                <h3 class="fw-bold mb-3">📞 Liên Hệ</h3>
                <p class="mb-1"><strong>Email:</strong> support@trungtambaohanh.vn</p>
                <p class="mb-1"><strong>Hotline:</strong> 0784615786</p>
                <p><strong>Địa chỉ:</strong> Hải Phòng, Thanh Khê, TP. Đà Nẵng</p>
            </div>
            <!-- Contact Form -->
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">✉️ Gửi Tin Nhắn</h3>
                <form>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Họ và tên" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="4" placeholder="Nội dung tin nhắn" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Gửi ngay</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
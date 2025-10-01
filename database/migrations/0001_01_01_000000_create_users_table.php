<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Họ tên
            $table->string('phone')->nullable(); // Số điện thoại
            $table->string('address')->nullable(); // Địa chỉ
            $table->string('email')->unique(); // Email
            $table->string('username')->unique(); // Tài khoản
            $table->string('password'); // Mật khẩu
            $table->enum('role', ['Admin', 'Thanhvien', 'Kythuat', 'Khachhang'])
                ->default('Khachhang'); // Loại tài khoản
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warranty_tickets', function (Blueprint $table) {
            $table->id();

            // Thông tin khách hàng
            $table->string('customer_name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();

            // Laptop
            $table->string('service_tag');
            $table->foreign('service_tag')->references('service_tag')->on('laptops')->onDelete('cascade');

            // Phiếu
            $table->text('description')->nullable();
            $table->enum('status', ['Chờ Xử Lý', 'Đang Xử Lý', 'Hoàn Thành', 'Đã Huỷ'])->default('Chờ Xử Lý');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_tickets');
    }
};

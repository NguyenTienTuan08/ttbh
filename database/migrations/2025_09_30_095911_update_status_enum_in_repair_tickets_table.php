<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("ALTER TABLE repair_tickets 
            MODIFY status ENUM(
                'Chờ Xử Lý',
                'Đang Xử Lý',
                'Hoàn Thành',
                'Đã Huỷ',
                'Đã Thanh Toán',
                'Chưa Thanh Toán',
                'Chờ Kiểm Tra Thanh Toán'
            ) NOT NULL DEFAULT 'Chờ Xử Lý'");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("ALTER TABLE repair_tickets 
            MODIFY status ENUM(
                'Chờ Xử Lý',
                'Đang Xử Lý',
                'Hoàn Thành',
                'Đã Huỷ',
                'Đã Thanh Toán',
                'Chưa Thanh Toán'
            ) NOT NULL DEFAULT 'Chờ Xử Lý'");
    }
};

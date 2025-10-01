<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Nguyễn Tiến Tuấn',
            'phone' => '0784615786',
            'address' => 'K322/81 Hải Phòng, Phường Thanh Khê, TP. Đà Nẵng',
            'email' => 'superpowerdn@gmail.com',
            'username' => 'admin',
            'password' => 'admin123',
            'role' => 'Admin',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    // Hiển thị form đăng ký
    public function create()
    {
        return view('auth.register');
    }

    // Xử lý lưu dữ liệu đăng ký
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        // Lưu user mới
        User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => $request->password, // ⚠️ plaintext như bạn yêu cầu
            'role'     => 'Khachhang', // mặc định khách hàng
        ]);

        // Sau khi đăng ký thành công -> chuyển về login
        return redirect()->route('login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }
}

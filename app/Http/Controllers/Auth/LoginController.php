<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    // Hiển thị form đăng nhập
    public function create()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Tìm user theo username hoặc email
        $user = User::where('username', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        // So sánh mật khẩu plaintext
        if ($user && $user->password === $request->password) {
            // Đăng nhập user bằng guard "web"
            Auth::login($user);

            // Regenerate session (bảo mật)
            $request->session()->regenerate();

            // Điều hướng theo role
            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Kythuat') {
                return redirect()->route('home');
            } elseif ($user->role === 'Thanhvien') {
                return redirect()->route('home');
            } else {
                return redirect()->route('home');
            }
        }

        return back()->withErrors([
            'username' => 'Sai tài khoản hoặc mật khẩu',
        ]);
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Đăng xuất thành công');
    }
}

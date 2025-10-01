<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ở đây có thể phân quyền nếu muốn (admin, technician, member, customer)
        $user = auth()->user();

        return view('home', compact('user'));
    }
}

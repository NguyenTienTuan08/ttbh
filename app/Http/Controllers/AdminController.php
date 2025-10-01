<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Trang dashboard admin
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home'); // Đổi 'home' thành tên view bạn muốn hiển thị
    }
}
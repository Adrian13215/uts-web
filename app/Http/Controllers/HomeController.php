<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama (Home Page).
     */
    public function index()
    {
        return view('homepage');
    }
}
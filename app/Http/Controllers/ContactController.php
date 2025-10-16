<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman Contact Us.
     */
    public function index()
    {
        return view('contact');
    }
    
    /**
     * Handle submission form kontak (non-fungsional, hanya demonstrasi).
     */
    public function send(Request $request)
    {
        // Dalam aplikasi nyata, ini akan mengirim email.
        // Untuk tujuan demonstrasi, kita hanya akan memvalidasi dan mengirim pesan sukses.
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        return redirect()->route('contact.index')->with('success', 'Pesan Anda telah berhasil terkirim! Terima kasih.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <--- INI BARIS YANG HARUS DITAMBAHKAN!

class HomeController extends Controller
{
    // ... sisa kode Anda di bawah ini
    public function index()
    {
        // Ambil 4 produk terbaru dari database
        $newProducts = Product::latest()->limit(4)->get(); // Baris ini sekarang akan dikenali
        
        // Kirim variabel $newProducts ke view 'welcome'
        return view('welcome', compact('newProducts'));
    }
}
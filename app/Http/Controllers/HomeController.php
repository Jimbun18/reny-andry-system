<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\Article;
use App\Models\Product; // <-- Import Model Product

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil FAQ dan urutkan
        $faqs = Faq::orderBy('urutan', 'asc')->get();

        // 2. Ambil Testimoni yang ditampilkan
        $testimonials = Testimonial::where('is_tampil', true)
                                   ->orderBy('created_at', 'desc')
                                   ->take(6)
                                   ->get();

        // 3. Ambil Artikel Blog
        $articles = Article::where('is_published', true)
                           ->orderBy('created_at', 'desc')
                           ->take(3)
                           ->get();

        // 4. Ambil SEMUA Produk Katalog (Untuk filter Javascript)
        // Kita gunakan orderBy terbaru agar produk baru muncul di atas
        $products = Product::orderBy('created_at', 'desc')->get();

        // 5. Definisikan Daftar Kategori Tetap (Harus sama dengan Opsi di Filament)
        $categories = [
            'Kebaya Wisuda',
            'Kebaya Lamaran',
            'Kebaya Pengantin',
            'Gaun Pesta',
            'Dress & Busana Wanita',
            'Batik Pria',
            'Batik Wanita'
        ];

        // Kirim semua data ke view
        return view('welcome', compact('faqs', 'testimonials', 'articles', 'products', 'categories'));
    }
}
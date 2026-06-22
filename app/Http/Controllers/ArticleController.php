<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Menampilkan semua artikel
    public function index()
    {
        // Mengambil artikel yang di-publish, urut dari yang terbaru, dan dibatasi 9 per halaman
        $articles = Article::where('is_published', true)
                           ->orderBy('created_at', 'desc')
                           ->paginate(9);
                           
        return view('blog.index', compact('articles'));
    }

    // Menampilkan detail 1 artikel
    public function show($id)
    {
        $article = Article::findOrFail($id);
        
        // Mengambil 3 artikel lain untuk rekomendasi "Baca Juga"
        $relatedArticles = Article::where('is_published', true)
                                    ->where('id', '!=', $id)
                                    ->orderBy('created_at', 'desc')
                                    ->take(3)
                                    ->get();

        return view('blog.show', compact('article', 'relatedArticles'));
    }
}
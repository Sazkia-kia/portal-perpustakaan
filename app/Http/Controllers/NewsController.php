<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index()
    {
        $news = News::latest()->paginate(10);

        return view('news.index', compact('news'));
    }

    /**
     * Show the form for creating a new news.
     */
    public function create()
    {
        return view('news.create');
    }

    /**
     * Store a newly created news.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'author_id' => 'nullable|integer|exists:users,id',
        ]);

        News::create($validated);

        return back()->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Remove the specified news.
     */
    public function destroy(News $news)
    {
        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
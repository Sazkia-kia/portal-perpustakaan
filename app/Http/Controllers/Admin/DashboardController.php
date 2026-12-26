<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();

        $totalRequests = BookRequest::count();

        $pendingRequests = BookRequest::where('status', 'pending')->count();

        $totalNews = News::count();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalRequests',
            'pendingRequests',
            'totalNews'
        ));
    }
}

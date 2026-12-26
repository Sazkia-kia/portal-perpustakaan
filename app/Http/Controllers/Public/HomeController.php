<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\InstitutionProfile;
use App\Models\DirectorMessage;
use App\Models\VisionMission;

class HomeController extends Controller
{
    public function index()
    {
        // Get institution profile from database
        $institute = InstitutionProfile::first();

        // Get director message from database
        $directorMessage = DirectorMessage::first();

        // Get vision and mission from database
        $visionMission = VisionMission::first();

        // Get study programs from database
        $programs = StudyProgram::all();

        // Get facilities from database
        $facilities = Facility::all();

        // Get statistics from database using Eloquent
        $totalBooks = Book::count();
        $availableBooksCount = Book::where('stock', '>', 0)->count();
        $totalNews = News::count();
        $totalAnnouncements = Announcement::where('is_active', true)->count();

        // Get books - available books only (for featured section)
        $availableBooks = Book::where('stock', '>', 0)->take(6)->get();

        // Get news
        $news = News::latest()->take(3)->get();

        // Get announcements
        $announcements = Announcement::where('is_active', true)->take(3)->get();

        return view('public.home', compact(
            'institute',
            'directorMessage',
            'visionMission',
            'programs',
            'facilities',
            'totalBooks',
            'availableBooksCount',
            'availableBooks',
            'totalNews',
            'totalAnnouncements',
            'news',
            'announcements'
        ));
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\InstitutionProfile;
use App\Models\DirectorMessage;
use App\Models\VisionMission;

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AnnouncementController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\InstitutionProfileController;

use App\Http\Controllers\StudyProgramController;

Route::get('/program-studi', [StudyProgramController::class, 'index'])
    ->name('program-studi.index');

// BERANDA
Route::get('/', [App\Http\Controllers\Public\HomeController::class, 'index'])
    ->name('home');

// KATALOG BUKU
Route::get('/books', function () {
    $query = Book::query();

    if (request('search')) {
        $search = request('search');

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhere('isbn', 'like', "%{$search}%");
        });
    }

    if (request('category')) {
        $query->where('category', request('category'));
    }

    $books = $query->latest()->paginate(12)->withQueryString();
    $categories = Book::select('category')->distinct()->pluck('category');

    return view('public.katalog', compact('books', 'categories'));
})->name('books.index');

// DETAIL BUKU
Route::get('/books/{book}', function (Book $book) {
    return view('public.detail-buku', compact('book'));
})->name('books.show');

// PROGRAM STUDI
Route::get('/program-studi', function () {
    $programs = StudyProgram::all();

    return view('public.program-studi', compact('programs'));
})->name('program-studi');

// FASILITAS
Route::get('/fasilitas', function () {
    $facilities = Facility::all();

    return view('public.fasilitas', compact('facilities'));
})->name('fasilitas');

// PROFIL PERPUSTAKAAN
Route::get('/profil', function () {
    $institute = InstitutionProfile::first();
    $directorMessage = DirectorMessage::first();

    return view('public.profil-perpustakaan', compact(
        'institute',
        'directorMessage'
    ));
})->name('profil');

// VISI DAN MISI
Route::get('/visi-misi', function () {
    $visionMission = VisionMission::first();

    return view('public.visi-misi', compact('visionMission'));
})->name('visi-misi');

// BERITA
Route::get('/news', function () {
    $news = News::latest()->paginate(9);

    return view('public.daftar-berita', compact('news'));
})->name('news.index');

// PENGUMUMAN
Route::get('/announcements', function () {
    $announcements = Announcement::where('is_active', true)
        ->latest()
        ->paginate(9);

    return view('public.daftar-pengumuman', compact('announcements'));
})->name('announcements.index');

// KONTAK
Route::get('/kontak', function () {
    $institute = InstitutionProfile::first();

    return view('public.kontak', compact('institute'));
})->name('kontak');

// FORM USULAN BUKU
Route::get('/book-requests/create', function () {
    return view('public.usulan-buku');
})->name('book-requests.create');

// SIMPAN USULAN BUKU
Route::post('/book-requests', [BookRequestController::class, 'store'])
    ->name('book-requests.store');

// LOGIN ADMIN
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

// LOGOUT ADMIN
Route::get('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

// ADMIN AREA
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('books', AdminBookController::class);

    Route::get('/book-requests', [BookRequestController::class, 'index'])
        ->name('book-requests.index');

    Route::put('/book-requests/{bookRequest}/status', [BookRequestController::class, 'updateStatus'])
        ->name('book-requests.status.update');

    Route::resource('news', AdminNewsController::class);

    Route::resource('announcements', AdminAnnouncementController::class);

    Route::get('/institution-profile/edit', [InstitutionProfileController::class, 'edit'])
        ->name('institution-profile.edit');

    Route::put('/institution-profile/update', [InstitutionProfileController::class, 'update'])
        ->name('institution-profile.update');
});

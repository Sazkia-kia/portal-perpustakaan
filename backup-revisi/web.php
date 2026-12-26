<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for the application. These
| routes are loaded by the Laravel Service Provider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\Public\HomeController::class, 'index'])->name('home');

// Auth routes
Route::get('admin/login', 'App\Http\Controllers\Admin\AuthController@showLoginForm')->name('admin.login');
Route::post('admin/login', 'App\Http\Controllers\Admin\AuthController@login');
Route::get('admin/logout', 'App\Http\Controllers\Admin\AuthController@logout')->name('admin.logout');

// Protected admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('admin/dashboard', 'App\Http\Controllers\Admin\DashboardController@index')->name('admin.dashboard');

    // Books CRUD (admin)
    Route::resource('admin/books', 'App\Http\Controllers\Admin\BookController');

    // Book Requests (admin)
    Route::get('admin/book-requests', 'App\Http\Controllers\BookRequestController@index')->name('admin.book-requests.index');
    Route::put('admin/book-requests/{request}/status', 'App\Http\Controllers\BookRequestController@updateStatus')->name('admin.book-requests.status.update');

    // News CRUD (admin)
    Route::resource('admin/news', 'App\Http\Controllers\Admin\NewsController');

    // Announcements CRUD (admin)
    Route::resource('admin/announcements', 'App\Http\Controllers\Admin\AnnouncementController');

    // Institution Profile (admin)
    Route::get('admin/institution-profile/edit', 'App\Http\Controllers\Admin\InstitutionProfileController@edit')->name('admin.institution-profile.edit');
    Route::put('admin/institution-profile/update', 'App\Http\Controllers\Admin\InstitutionProfileController@update')->name('admin.institution-profile.update');
});

// Book routes (public)
Route::get('books', 'App\Http\Controllers\BookController@index')->name('books.index');
Route::get('books/create', 'App\Http\Controllers\BookController@create')->name('books.create');
Route::post('books', 'App\Http\Controllers\BookController@store')->name('books.store');
Route::get('books/{book}/edit', 'App\Http\Controllers\BookController@edit')->name('books.edit');
Route::put('books/{book}', 'App\Http\Controllers\BookController@update')->name('books.update');
Route::delete('books/{book}', 'App\Http\Controllers\BookController@destroy')->name('books.destroy');

// Book request routes (public)
Route::get('book-requests', 'App\Http\Controllers\BookRequestController@index')->name('book-requests.index');
Route::put('book-requests/{request}/status', 'App\Http\Controllers\BookRequestController@updateStatus')->name('book-requests.update-status');

// News routes (public)
Route::get('news', 'App\Http\Controllers\NewsController@index')->name('news.index');
Route::get('news/create', 'App\Http\Controllers\NewsController@create')->name('news.create');
Route::post('news', 'App\Http\Controllers\NewsController@store')->name('news.store');
Route::delete('news/{news}', 'App\Http\Controllers\NewsController@destroy')->name('news.destroy');

// Announcement routes (public)
Route::get('announcements', 'App\Http\Controllers\AnnouncementController@index')->name('announcements.index');
Route::get('announcements/create', 'App\Http\Controllers\AnnouncementController@create')->name('announcements.create');
Route::post('announcements', 'App\Http\Controllers\AnnouncementController@store')->name('announcements.store');
Route::delete('announcements/{news}', 'App\Http\Controllers\AnnouncementController@destroy')->name('announcements.destroy');
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = User::where('email', $request->email)->first();

            if ($user && $user->isAdmin()) {
                Auth::login($user);

                return redirect()->intended(route('admin.dashboard'));
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Akun tidak memiliki akses administrator.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Kredensial yang Anda masukkan salah.',
        ]);
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        $totalBooks = \App\Models\Book::count();
        $availableBooks = \App\Models\Book::available()->count();
        $totalRequests = \App\Models\BookRequest::count();
        $pendingRequests = \App\Models\BookRequest::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'totalBooks' => $totalBooks,
            'availableBooks' => $availableBooks,
            'totalRequests' => $totalRequests,
            'pendingRequests' => $pendingRequests,
        ]);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();

        if (!$user->isAdmin()) {
            Auth::logout();

            return redirect()->route('admin.login')
                ->with('error', 'Anda tidak memiliki akses administrator.');
        }

        return $next($request);
    }
}
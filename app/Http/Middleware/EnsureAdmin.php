<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            $email = $request->input('email') ?? session('email');
            $route = ($email && User::where('email', $email)->exists()) ? 'login' : 'signup';

            return redirect()->route($route);
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
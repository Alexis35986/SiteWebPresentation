<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = session('user');
        if (!$user || $user->role !== 'super') {
            return redirect()->route('accueil')->with('error', 'Accès réservé au super utilisateur.');
        }
        return $next($request);
    }
}
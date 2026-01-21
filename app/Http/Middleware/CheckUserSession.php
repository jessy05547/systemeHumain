<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur a une session valide
        if (!session()->has('utilisateur_id')) {
            return redirect('/auth/login')->with('error', 'Veuillez vous authentifier d\'abord.');
        }

        return $next($request);
    }
}

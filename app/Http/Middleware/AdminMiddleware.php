<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Si l'utilisateur n'est pas connecté OU s'il n'est pas admin
    if (!auth()->check() || !auth()->user()->is_admin) {
        // On le renvoie vers le dashboard classique avec un message d'erreur
        return redirect('/dashboard')->with('error', "Accès refusé. Vous n'êtes pas administrateur.");
    }

    return $next($request);
}
}

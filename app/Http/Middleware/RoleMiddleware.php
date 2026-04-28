<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pour l'instant, on autorise tout le monde
        // Version simple - à adapter selon votre système d'auth
        return $next($request);
    }
    
    // Version avec authentification (si vous avez des utilisateurs)
    /*
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Accès non autorisé');
        }
        
        return $next($request);
    }
    */
}
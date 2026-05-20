<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBusinessHours
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hour = date('H');

        // Bloqueia antes das 08h e depois das 18h
        if ($hour < 8 || $hour >= 18) {
            return redirect('/acesso-bloqueado');
        }

        return $next($request);
    }
}
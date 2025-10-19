<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class UserAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        if($field ==='id' && $user->id !== $value) {
            abort(403, 'Acceso no autorizado.');
        }
        if($field ==='name' && $user->name !== $value) {
            abort(403, 'Acceso no autorizado.');
        }
        if($field ==='email' && $user->email !== $value) {
            abort(403, 'Acceso no autorizado.');
        }
        return $next($request);
    }
}

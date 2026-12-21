<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $type): Response
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        if (session('user_type') !== $type) {
            return redirect('/login');
        }


        return $next($request);
    }
}

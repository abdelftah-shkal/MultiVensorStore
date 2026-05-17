<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isAdmain
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,...$type): Response
    {
        $user = $request->user();
        if ($user && in_array($user->type, $type)) {
            return $next($request);
        }
        return redirect()->route('login');
    }
}

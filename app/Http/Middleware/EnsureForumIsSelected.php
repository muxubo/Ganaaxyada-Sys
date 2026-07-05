<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;

class EnsureForumIsSelected
{
    public function handle($request, Closure $next)
    {
        $allowedRoutes = [
            'dashboard',
            'your.dashboard', // forum selection route
            'logout',
        ];

        if (!Session::has('selected_forum_id') && !in_array(Route::currentRouteName(), $allowedRoutes)) {
            abort(403, 'Please select a forum first.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use App\Domain\User\UserService;
class AdminRequests
{
    public function __construct(protected UserService $userService)
    {

    }
    public function handle(Request $request, Closure $next)
    {
        // Logic to determine if the request should be allowed
        if ($this->userService->getRole() != 'admin') {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        return $next($request);
    }
}
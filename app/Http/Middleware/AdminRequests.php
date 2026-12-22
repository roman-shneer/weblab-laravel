<?php

namespace App\Http\Middleware;

use App\Domain\User\UserService;
use Closure;
use Illuminate\Http\Request;

class AdminRequests
{
    public function __construct(protected UserService $userService) {}

    public function handle(Request $request, Closure $next)
    {
        if ($this->userService->getRole() != 'admin') {
            return redirect('/')->with('error', 'You do not have admin access.');
        }

        return $next($request);
    }
}

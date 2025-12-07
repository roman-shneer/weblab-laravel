<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class AdminRequests
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user()
        ->with('role_user.roles')
        ->where('id', Auth::id())
        ->first()
        ->toArray();
        
        // Logic to determine if the request should be allowed
        if (($user['role_user'][0]['roles']['name']??'')!='admin') {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        return $next($request);
    }
}
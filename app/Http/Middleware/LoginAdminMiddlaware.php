<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class LoginAdminMiddlaware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();  

        if($user->roles!='admin')
        {
            return redirect()->route('admin.login')->with('error','không có quyền vào admin!');
        }
        return $next($request);
    }
}

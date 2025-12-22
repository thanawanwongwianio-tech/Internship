<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRoleId = Auth::user()->role_id;
        
        // เช็คว่า Role ID ของ User อยู่ในลิสต์ที่อนุญาตไหม (เช่น 1,2)
        if (!in_array((string)$userRoleId, $roles)) {
             return new Response(
                '<div style="display:flex;justify-content:center;align-items:center;height:100vh;font-family:sans-serif;font-size:24px;">คุณไม่มีสิทธิ์เข้าถึง</div>',
                403
            );
        }

        return $next($request);
    }
}
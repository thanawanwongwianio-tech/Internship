<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        // 1. ถ้ายังไม่ Login ดีดไปหน้า Login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. ดึง Role ID ของ User ปัจจุบัน
        $userRoleId = Auth::user()->role_id;

        // 3. เช็คสิทธิ์
        // Super Admin (Role 1) เข้าได้ทุกที่
        if ($userRoleId == 1) {
            return $next($request);
        }

        // เช็คว่า Role ของ User อยู่ในลิสต์ที่อนุญาตหรือไม่
        if (!in_array((string)$userRoleId, $allowedRoles)) {
            return response('คุณไม่มีสิทธิ์เข้าถึง', 403)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }

        return $next($request);
    }
}
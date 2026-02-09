<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response; // <--- เพิ่มบรรทัดนี้


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->appendToGroup('web', \App\Http\Middleware\SetLocale::class);
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
        /* $middleware->validateCsrfTokens(except: [
            '/',
            '/logout',
            '/login',
        ]); */
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // [2] เพิ่มโค้ดส่วนนี้เพื่อดักจับหน้า 419 โดยเฉพาะ
        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() === 419) {
                return back()->with([
                    'error' => 'หน้าเว็บหมดอายุ (Page Expired) กรุณาลองใหม่อีกครั้ง',
                ]);
            }
            return $response;
        });
    })->create();

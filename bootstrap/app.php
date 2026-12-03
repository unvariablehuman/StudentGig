<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);

        // User yang sudah login lalu membuka /login atau /register diarahkan ke dashboard sesuai role.
        $middleware->redirectUsersTo(fn (Request $request) => route($request->user()->dashboardRoute()));

        // Di Azure App Service, HTTPS diterima load balancer lalu diteruskan ke app sebagai HTTP.
        // TRUSTED_PROXIES=* membuat Laravel membaca X-Forwarded-Proto, sehingga URL aset & form tetap https.
        // Kosong di lokal (tidak ada proxy).
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

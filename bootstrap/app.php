<?php

use App\Http\Middleware\IsGuest;
use App\Http\Middleware\IsLoggedIn;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'isLoggedIn' => IsLoggedIn::class,
            'isGuest' => IsGuest::class,
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        // Saat di-tunnel (mis. ngrok), TLS di-terminasi di proxy lalu Laravel
        // menerima HTTP + header X-Forwarded-*. Percayai proxy itu supaya
        // asset()/route() menghasilkan URL https dan tidak diblokir browser
        // sebagai mixed content. Batasi ini jika aplikasi dipasang di produksi.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Pastikan redirect auth/guest terjadi sebelum route model binding.
        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: IsLoggedIn::class,
        );

        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: IsGuest::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

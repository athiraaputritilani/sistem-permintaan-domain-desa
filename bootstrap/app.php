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

        // Registrasi middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'nocache' => \App\Http\Middleware\NoCache::class,
        ]);

        // Arahkan pengguna berdasarkan role akun
        $middleware->redirectUsersTo(function (Request $request) {

            $user = $request->user();

            return match ($user?->role) {
                'admin' => route('admin.dashboard'),

                'operator' => route('operator.dashboard'),

                'pimpinan' => route('admin.laporan.index'),

                default => route('home'),
            };
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();

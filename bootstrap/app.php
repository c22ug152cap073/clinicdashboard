<?php

use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn() => route('home'));

        $middleware->redirectUsersTo(function () {
            /** @var User|null $user */
            $user = Auth::user();

            if (! $user) {
                return route('home');
            }

            return match ($user->role) {
                'admin' => route('admin.dashboard'),
                'doctor' => route('doctor.dashboard'),
                'receptionist' => route('receptionist.dashboard'),
                default => route('home'),
            };
        });

        $middleware->alias([
            'staff' => \App\Http\Middleware\EnsureStaffRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
        $middleware->redirectGuestsTo(fn (Request $r) =>
            $r->is('driver*') ? route('driver.login') : route('admin.login'));
        $middleware->redirectUsersTo(fn (Request $r) =>
            $r->user()?->role === 'admin' ? route('admin.dashboard') : route('driver.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

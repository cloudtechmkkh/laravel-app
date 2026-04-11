<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function(){
            Route::middleware('web')->prefix('owner')->name('owner.')->group(__DIR__ . '/../routes/owner.php');
            Route::middleware('web')->prefix('admin')->name('admin.')->group(__DIR__ . '/../routes/admin.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //非ログイン時はログイン画面にリダイレクト
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->routeIs('owner*')) {
                return $request->expectsJson() ? null : route('owner.login');
            } elseif ($request->routeIs('admin*')) {
                return $request->expectsJson() ? null : route('admin.login');
            }

            return $request->expectsJson() ? null : route('user.login');
        });

        //ログイン済みなら各ガードに対応するダッシュボードへリダイレクト
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->routeIs('owner*') && auth('owners')->check()) {
                return route('owner.dashboard');
            } elseif ($request->routeIs('admin*') && auth('admin')->check()) {
                return route('admin.dashboard');
            }

            return route('items.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

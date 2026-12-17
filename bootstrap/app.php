<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\PreventBackHistory;
use \App\Http\Middleware\NoBackCache;



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth'  => Authenticate::class,
            'admin' => AdminMiddleware::class,
            'auth-user' => AuthMiddleware::class,
            'PreventBackHistory'=> PreventBackHistory::class,
            'no.back.cache' => NoBackCache::class,


        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // لو إجمالي حجم الصور المرفوعة أكبر من post_max_size على السيرفر،
        // PHP بيرفض الطلب كله. بنرجّع الأدمن للصفحة برسالة واضحة بدل صفحة خطأ 413.
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            $limit = ini_get('post_max_size');

            return back()->withErrors([
                'images' => "إجمالي حجم الصور أكبر من المسموح على السيرفر ({$limit}). ارفع صور أقل في المرة الواحدة، أو كبّر post_max_size من إعدادات PHP في الاستضافة.",
            ]);
        });
    })
    ->create();

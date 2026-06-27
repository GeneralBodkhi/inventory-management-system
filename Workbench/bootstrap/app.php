<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        $exceptions->render(function (Throwable $e, Request $request) {
            
            if ($request->is('request-docs*')) {
                return null;
            }

            if ($request->is('api/*') || $request->wantsJson()) {

                if ($e instanceof ModelNotFoundException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Запрашиваемый ресурс не найден.'
                    ], 404);
                }

                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Указанный эндпоинт не существует.'
                    ], 404);
                }

                if ($e instanceof AccessDeniedHttpException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Доступ запрещен. У вас недостаточно прав или ресурс принадлежит другому филиалу.'
                    ], 403);
                }

                if ($e instanceof AuthenticationException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Вы не авторизованы. Передайте валидный Bearer токен.'
                    ], 401);
                }

                if ($e instanceof ValidationException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Переданные данные не прошли валидацию.',
                        'errors' => $e->errors(),
                    ], 422);
                }

                if (!config('app.debug')) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Внутренняя ошибка сервера. Мы уже чиним её.'
                    ], 500);
                }
            }
        });

    })->create();
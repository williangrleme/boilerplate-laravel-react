<?php

declare(strict_types=1);

use App\Exceptions\GenericException;
use App\Exceptions\ValidateDeleteException;
use App\Helpers\ResponseUtil;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'check-permission' => CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (Throwable $e, Request $request): ?JsonResponse {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            return match (true) {
                $e instanceof ValidationException => response()->json(
                    ResponseUtil::makeError($e->getMessage(), $e->errors()), 422),
                $e instanceof AuthenticationException => response()->json(
                    ResponseUtil::makeError('Não autenticado.'), 401),
                $e instanceof ModelNotFoundException,
                $e instanceof NotFoundHttpException => response()->json(
                    ResponseUtil::makeError('Recurso não encontrado.'), 404),
                $e instanceof MethodNotAllowedHttpException => response()->json(
                    ResponseUtil::makeError('Método não permitido.'), 405),
                $e instanceof HttpException && $e->getStatusCode() === 403 => response()->json(
                    ResponseUtil::makeError('Você não tem permissão para esta ação.'), 403),
                $e instanceof ValidateDeleteException => response()->json(
                    ResponseUtil::makeError($e->getMessage()), 409),
                $e instanceof GenericException => response()->json(
                    ResponseUtil::makeError($e->getMessage()), 400),
                default => null,
            };
        });
    })->create();

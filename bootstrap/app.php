<?php

use App\Exceptions\AppException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $envelope = fn (string $message, int $status) => response()->json(
            ['status' => false, 'message' => $message, 'data' => null],
            $status,
        );

        $exceptions->render(fn (AppException $e) => $envelope($e->getMessage(), $e->getStatus()));

        $exceptions->render(fn (ModelNotFoundException $e) => $envelope('Resource not found.', 404));

        $exceptions->render(fn (AuthorizationException $e) => $envelope('This action is unauthorized.', 403));

        $exceptions->render(function (ValidationException $e, Request $request) {
        if (! $request->expectsJson()) {
            return null;
        }

        return response()->json([
            'status'  => false,
            'message' => collect($e->errors())->flatten()->first() ?? 'Validation failed.',
            'data'    => null,
            'errors'  => $e->errors(),
        ], 422);
    });

        // Catch-all: only fires for API requests, keeps non-API routes using default HTML handling
        $exceptions->render(function (\Throwable $e, Request $request) use ($envelope) {
            if (! $request->expectsJson()) {
                return null;
            }
              Log::warning('Exception caught', [
        'type'    => $e::class,
        'message' => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
        'url'     => $request->fullUrl(),
        'method'  => $request->method(),
    ]);

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $message = $status < 500 ? $e->getMessage() : 'Server error. Please try again later.';

            if ($status >= 500) {
                Log::error($e->getMessage(), [
                    'exception' => $e::class,
                    'file'      => $e->getFile(),
                    'line'      => $e->getLine(),
                    'url'       => $request->fullUrl(),
                    'method'    => $request->method(),
                ]);
            }

            return $envelope($message ?: 'Server error. Please try again later.', $status);
        });
    })->create();

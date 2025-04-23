<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Helpers\ApiResponse;
use App\Helpers\ResponseHelper;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (Throwable $e, $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            if ($e instanceof ValidationException) {
                return ResponseHelper::error('Validation failed.', $e->errors(), 422);
            }

            if ($e instanceof NotFoundHttpException) {
                return ResponseHelper::error('Resource not found.', null, 404);
            }

            return ResponseHelper::error(
                env('APP_DEBUG') ? $e->getMessage() : 'Er is iets misgegaan, probeer het opnieuw.',
                env('APP_DEBUG') ? $e->getTrace() : null,
                500
            );
        });
    }
}

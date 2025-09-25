<?php

use App\Exceptions\TranslatableException;
use App\Http\Middleware\EnsureEmailIsVerified;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsOwnerCompany;
use App\Http\Middleware\Localize;
use App\Http\Middleware\StripeSubscribed;
use Bepsvpt\SecureHeaders\SecureHeadersMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Stripe\Exception\ApiErrorException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // $middleware->api(prepend: [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);
        // $middleware->alias([
        //     // 'block-in-production' => BlockInProduction::class,
        //     'verified'            => EnsureEmailIsVerified::class,
        //     'localize' => Localize::class,
        //     // 'throttle_login'      => ThrottleLogin::class,
        // ]);

        // // $middleware->append(SecureHeadersMiddleware::class);
        // $middleware->append(Localize::class);
        // // $middleware->prepend(Localize::class);

        // $middleware->preventRequestsDuringMaintenance(except: [
        //     'auth/login',
        //     'maintenance/up',
        //     'maintenance/down',
        // ]);
        // $middleware->trustProxies(
        //     headers: Request::HEADER_X_FORWARDED_FOR |
        //         Request::HEADER_X_FORWARDED_HOST |
        //         Request::HEADER_X_FORWARDED_PORT |
        //         Request::HEADER_X_FORWARDED_PROTO |
        //         Request::HEADER_X_FORWARDED_AWS_ELB
        // );
        $middleware->append(SecureHeadersMiddleware::class);
        $middleware->append(Localize::class);
        $middleware->preventRequestsDuringMaintenance(except: [
            'auth/login',
            'maintenance/up',
            'maintenance/down',
        ]);
        $middleware->trustProxies(
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO |
                Request::HEADER_X_FORWARDED_AWS_ELB
        );
        $middleware->alias([
            // 'block-in-production' => BlockInProduction::class,
            'verified'            => EnsureEmailIsVerified::class,
            'localize' => Localize::class,
            'admin' => IsAdmin::class,
            'owner-company' => IsOwnerCompany::class,
            'subscribed' => StripeSubscribed::class,
            // 'throttle_login'      => ThrottleLogin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontFlash([
            'current_password',
            'new_password',
            'password',
            'password_confirmation',
        ]);

        $exceptions->dontReport([
            Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException::class,
            NotFoundHttpException::class,
        ]);

        $exceptions->renderable(function (Throwable $e, $request) {
            if (!$request->expectsJson()) {
                return;
            }

            // ✅ Tangani TranslatableException secara langsung
            if ($e instanceof \App\Exceptions\TranslatableException) {
                return $e->render($request);
            }

            if ($e instanceof AuthenticationException) {
                throw new \App\Exceptions\TranslatableException(
                    status: 401,
                    error: $e->getMessage(),
                    message: 'api.ERROR.AUTH.UNAUTHENTICATED',
                    previous: $e,
                    shouldReport: false
                );
            }

            if ($e instanceof AuthorizationException || $e instanceof AccessDeniedHttpException) {
                throw new \App\Exceptions\TranslatableException(
                    status: 403,
                    error: $e->getMessage(),
                    message: 'api.ERROR.AUTH.UNAUTHORIZED',
                    previous: $e,
                    shouldReport: false
                );
            }

            if ($e instanceof ModelNotFoundException) {
                throw new \App\Exceptions\TranslatableException(
                    status: 404,
                    error: $e->getMessage(),
                    message: 'api.ERROR.MODEL_NOT_FOUND',
                    previous: $e,
                    shouldReport: false
                );
            }

            if ($e instanceof NotFoundHttpException) {
                throw new \App\Exceptions\TranslatableException(
                    status: $e->getStatusCode(),
                    error: $e->getMessage(),
                    message: 'api.ERROR.ROUTE_NOT_FOUND',
                    previous: $e,
                    shouldReport: false
                );
            }

            if ($e instanceof ValidationException) {
                throw new \App\Exceptions\TranslatableException(
                    status: $e->status,
                    error: collect($e->errors())->flatten()->implode(' '),
                    message: 'api.ERROR.VALIDATION',
                    previous: $e,
                    messageTranslatable: false,
                    shouldReport: false
                );
            }

            if ($e instanceof HttpException && App::isDownForMaintenance()) {
                throw new \App\Exceptions\TranslatableException(
                    status: $e->getStatusCode(),
                    error: 'Application under maintenance.',
                    message: 'api.ERROR.MAINTENANCE',
                    previous: $e,
                    shouldReport: false
                );
            }

            if ($e instanceof ApiErrorException) {
                throw new TranslatableException(
                    status: $e->getHttpStatus(),
                    error: $e->getMessage(),
                    message: 'api.ERROR.STRIPE',
                    previous: $e,
                    shouldReport: false
                );
            }

            // ✅ Fallback generic error handling
            $error = get_class($e) . ' in ' . basename($e->getFile()) . ' line ' . $e->getLine() . ': ' . $e->getMessage();

            throw new \App\Exceptions\TranslatableException(
                status: $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface && $e->getStatusCode() !== null
                    ? $e->getStatusCode()
                    : 500,
                error: config('app.debug') && !App::runningUnitTests()
                    ? $error
                    : 'Something went wrong.',
                message: 'api.ERROR.SOMETHING_WENT_WRONG',
                previous: $e
            );
        });
    })
    ->create();

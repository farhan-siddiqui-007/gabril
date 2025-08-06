<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;
class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    public function render($request, Throwable $exception)
    {
        // 401: Unauthenticated
        if ($exception instanceof AuthenticationException) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // 403: Forbidden
        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // 404: Not Found (route or model)
        if ($exception instanceof NotFoundHttpException || $exception instanceof ModelNotFoundException) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        // 405: Method Not Allowed
        if ($exception instanceof MethodNotAllowedHttpException) {
            return response()->json(['message' => 'Method Not Allowed'], 405);
        }

        // 422: Validation errors
        if ($exception instanceof ValidationException) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $exception->errors()
            ], 422);
        }

        // Any other HTTP error
        if ($exception instanceof HttpException) {
            return response()->json([
                'message' => $exception->getMessage() ?: 'HTTP Error'
            ], $exception->getStatusCode());
        }

        // 500: Internal server or unknown error
        return response()->json([
            'message' => 'Server Error',
            'error' => config('app.debug') ? $exception->getMessage() : null
        ], 500);
    }
}

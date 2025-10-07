<?php

namespace App\Exceptions;

use App\Traits\ApiResponse;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponse;
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function render($request, Throwable $e)
    {
        if ($e instanceof ValidationException) {
            return $this->errorResponse('Validation error', 422, $e->errors());
        }

        if ($e instanceof NotFoundHttpException) {
            return $this->errorResponse('Resource not found', 404);
        }

        if ($e instanceof QueryException && str_contains($e->getMessage(), 'invalid input syntax for type bigint')) {
            return $this->errorResponse('Invalid ID format. The ID must be a number.', 400);
        }

        return $this->errorResponse($e->getMessage(), 500);
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}

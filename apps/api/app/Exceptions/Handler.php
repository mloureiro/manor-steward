<?php

namespace App\Exceptions;

use App\Exceptions\Http\HttpException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Throwable;

class Handler extends ExceptionHandler
{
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

    /**
     * Register the exception handling callbacks for the application.
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (HttpException $e, Request $request) {
            if ($request->expectsJson()) {
                $response = [
                    'code' => $e->getErrorCode(),
                    'message' => $e->getMessage(),
                ];

                if ($errors = $e->getErrors()) {
                    $response['errors'] = $errors;
                }

                if ($meta = $e->getMeta()) {
                    $response['meta'] = $meta;
                }

                return response()->json($response, $e->getStatusCode());
            }
        });
    }
}

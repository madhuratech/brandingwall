<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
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
     * @return void
     */
    public function register()
    {
        $this->reportable(function (\Illuminate\Session\TokenMismatchException $e) {
            \Illuminate\Support\Facades\Log::warning('CSRF Token Mismatch detected:', [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'request_ip' => request()->ip(),
                'request_token' => request()->input('_token') ?: request()->header('X-CSRF-TOKEN'),
                'session_token' => request()->session() ? request()->session()->token() : null,
                'session_id' => request()->session() ? request()->session()->getId() : null,
                'user_agent' => request()->userAgent()
            ]);
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}

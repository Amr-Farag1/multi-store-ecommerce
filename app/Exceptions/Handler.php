<?php

namespace App\Exceptions;

use GuzzleHttp\Psr7\Query;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Request;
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
        QueryException::class,
        InvalidOrderException::class,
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
       $this->renderable(function (QueryException $e, $request) {
    if ($e->getCode() == 23000) {
        $message = 'Foreign key constraint failed';
    } else {
        $message = $e->getMessage();
    }

    if ($request->expectsJson()) {
        return response()->json([
            'message' => $message,
        ], 400);
    }

    return redirect()
        ->back()
        ->withInput()
        ->with('danger', $message);
});
    }
}

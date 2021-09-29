<?php

namespace App\Exceptions;

use Exception;
use App\System;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
     * Report or log an exception.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
        //return parent::render($request, $exception);
        if ($exception instanceof NotFoundHttpException) {

            if(strpos(\Request::fullUrl(),'/app/survey-app') !== false)
                return redirect()->guest('/app/survey-app/login');
            else return redirect('/');

        }
        if(!empty($exception->getMessage())){

            $message = "Message : ".$exception->getMessage().", File : ".$exception->getFile().", Line : ".$exception->getLine();
            System::ErrorLogWrite(json_encode($exception));
        }

        if(app()->environment() === 'production') {
            if(strpos(\Request::fullUrl(),'/app/survey-app') !== false)
                return redirect()->guest('/app/survey-app/login');
            else return view('auth.404');
        } else {
            return parent::render($request, $exception);
        }
    }
}

<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\SetLang;
use App\Http\Middleware\CountryCheck;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        // $middleware->append(AgeCheck::class); // globally set the middlewares - 1 type
        // $middleware->append(CountryCheck::class);
        
$middleware->appendToGroup('SetLang', SetLang::class);

        $middleware->appendToGroup('check1', [ //group middlewares - 2 type
                                                    //route middlewares - 3 type for this middleware you cannot add in app.php file you can direct access these type of middlewares in web.php
            AgeCheck::class,
            CountryCheck::class
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

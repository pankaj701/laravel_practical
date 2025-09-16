<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/***********************************************ADMIN*****************************************************/



    Route::get('/view-clear', function () {
        $exitCode = Artisan::call('route:cache');
        $exitCode = Artisan::call('config:cache');
        $exitCode = Artisan::call('cache:clear');
        $exitCode = Artisan::call('view:clear');
        return 'View cache cleared';
    });

    Route::get('/link', function () {
        $exitCode = Artisan::call('storage:link');
        $exitCode = Artisan::call('queue:work');
        return true;
    });

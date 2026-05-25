<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return response()->json([
        'message' => 'Gaza backend Laravel API is running.',
        'routes' => '/v1 (ex. /v1/settings)',
        'production_hint' => 'Production : https://api.handgoodness.org/v1/...',
    ]);
});

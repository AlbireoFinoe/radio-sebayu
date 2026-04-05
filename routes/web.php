<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RequestController;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/request-lagu', [RequestController::class, 'store'])->name('request.store');
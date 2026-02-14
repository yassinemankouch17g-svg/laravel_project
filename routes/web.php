<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('layouts.app');
});
Route::resource('documents',DocumentController::class);

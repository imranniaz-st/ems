<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/email/open/{id}', [EmailTrackingController::class, 'open']);

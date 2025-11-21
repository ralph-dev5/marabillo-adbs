<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// When "Get Started" is clicked → go to /post
Route::get('/get-started', function () {
    return redirect()->route('post.index');
})->name('get.started');


// Resource route for PostController
Route::resource('post', PostController::class);

Route::get('/layout', function () {
    return view('layout');
})->name('layout');


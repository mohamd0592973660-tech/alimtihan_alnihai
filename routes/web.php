<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
Route::redirect('/home', '/books');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/books', [BookController::class,'index']);
    Route::get('/books/create', [BookController::class,'create']);
    Route::post('/books/store', [BookController::class,'store']);
    Route::get('/books/edit/{id}', [BookController::class,'edit']);
    Route::post('/books/update/{id}', [BookController::class,'update']);
    Route::get('/books/delete/{id}', [BookController::class,'delete']);
    
});
<?php
use App\Http\Controllers\BookController;

use Illuminate\Support\Facades\Route;

Route::resource('books', BookController::class);

Route::get('/index', [BookController::class, 'index'])->name('books.index');
Route::get('/create', [BookController::class, 'create'])->name('books.create');
Route::get('/store', [BookController::class, 'store'])->name('books.store');
Route::get('/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
Route::put('/update/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete('/destroy/{id}', [BookController::class, 'destroy'])->name('books.destroy');

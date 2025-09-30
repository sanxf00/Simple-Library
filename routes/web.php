<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/books', [BookController::class, 'index']);           // List semua buku
Route::post('/books', [BookController::class, 'store']);          // Tambah buku
Route::get('/books/{id}', [BookController::class, 'show']);       // Detail buku
Route::put('/books/{id}', [BookController::class, 'update']);     // Update buku
Route::delete('/books/{id}', [BookController::class, 'destroy']); // Hapus buku

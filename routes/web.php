<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;


Route::get('/library', [LibraryController::class, 'index']);

Route::get('/books', [BookController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/genres', [GenreController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});

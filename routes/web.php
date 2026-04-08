<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\LoginCotroller;

Route::get('/login', [LoginCotroller::class, 'showLogin'])->name('login');
Route::post('/login', [LoginCotroller::class, 'processLogin']);

Route::get('/createacc', [LoginCotroller::class, 'showRegister']);
Route::post('/register', [LoginCotroller::class, 'processRegister']);

Route::get('/dashboard', [LoginCotroller::class, 'dashboard'])->name('dashboard');
Route::post('/logout', [LoginCotroller::class, 'logout'])->name('logout');

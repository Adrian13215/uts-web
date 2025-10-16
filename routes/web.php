<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ContactController;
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

// Route::get('/', function () {
//     return redirect()->route('item.index');
// });
// 1. Halaman Utama (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Halaman CRUD Pegawai (Model Item)
Route::resource('item', ItemController::class);

// 3. Halaman Contact Us (Baru)
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send'); // Untuk menangani form
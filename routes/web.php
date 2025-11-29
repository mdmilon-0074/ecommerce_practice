<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController2;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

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
Route::get('/mail', [ProductController::class, 'mail']);


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


 
Route::get('/dashboard2', [ProfileController::class, 'dashboard2'])->middleware('admin_auth');
Route::get('/dashboard3', [ProfileController::class, 'dashboard3'])->middleware('user_auth');
Route::get('/logout2', [ProfileController::class, 'logout2']);
Route::get('/product', [ProductController::class, 'product']);
Route::get('/add-to-cart/{id}', [ProductController::class, 'add_cart']);
Route::get('/show-cart', [ProductController::class, 'show_cart']);
Route::get('/cart-clear', [ProductController::class, 'cart_clear']);
Route::resource('products',ProductController2::class);


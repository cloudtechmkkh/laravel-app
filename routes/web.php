<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\ItemsController;
use App\Http\Controllers\User\CartController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('user.welcome');
// });

// Route::get('/dashboard', function () {
//     return view('user.dashboard');
// })->middleware(['auth:users'])->name('dashboard');

Route::middleware('auth:users')
->group(function() {
    Route::get('/', [ItemsController::class, 'index'])->name('items.index');
    Route::get('show/{item}', [ItemsController::class, 'show'])->name('items.show');
});

Route::prefix('cart')
->middleware('auth:users')
->group(function() {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('add', [CartController::class, 'add'])->name('cart.add');
    Route::post('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::delete('delete/{item}', [CartController::class, 'delete'])->name('cart.delete');
    Route::get('success', [CartController::class, 'success'])->name('cart.success');
    Route::get('cancel', [CartController::class, 'cancel'])->name('cart.cancel');
});

Route::middleware('auth:users')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::name('user.')->group(function () {
    require __DIR__.'/auth.php';
});

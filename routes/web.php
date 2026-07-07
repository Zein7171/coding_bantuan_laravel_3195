<?php

use App\Models\Category;
use App\Models\Partner;
use App\Models\Event;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\EventController; 
use App\Http\Controllers\CheckoutController; // Panggil class checkout di sini

Route::get('/', function () {
    $categories = Category::all();
    $partners = Partner::all();
    $events = Event::all(); 
    return view('welcome', compact('categories', 'partners', 'events'));
});

// ==========================================
// RUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/checkout/{event}', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout/{event}', [CheckoutController::class, 'store'])->name('checkout.store');

// ==========================================
// RUTE ADMIN (Wajib login)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('events', AdminEventController::class);
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    });
});
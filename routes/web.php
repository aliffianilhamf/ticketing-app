<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Event
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Checkout Route (Hanya untuk user yang login)
Route::middleware('auth')->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');

    // Riwayat Pemesanan User
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders.index');
});

require __DIR__ . '/auth.php';

// Admin Routes
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Redirect /admin/dashboard ke /admin/categories jika ada yang mengakses manual
    Route::redirect('/dashboard', '/admin/categories');

    // Category Management
    Route::resource('categories', CategoryController::class);

    // 1. Route Event (Otomatis buat index, create, store, edit, update, destroy)
    Route::resource('events', EventController::class);

    // 2. Route Tiket (Nested di dalam events)
    // URL nanti jadi: /admin/events/{event}/tickets
    Route::resource('events.tickets', TicketController::class)->shallow();

    // 3. Route Order / Transaksi (Hanya index dan show)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Note: ->shallow() membuat URL edit/delete lebih pendek.
    // Tanpa shallow: /admin/events/{event}/tickets/{ticket}
    // Dengan shallow: /admin/tickets/{ticket} (untuk update/destroy)
});

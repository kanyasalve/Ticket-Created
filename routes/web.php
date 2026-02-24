<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketReplyController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Register
Route::get('/register', [RegistrationController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegistrationController::class, 'register']);

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Protected Routes (Need Login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

 Route::get('/user/tickets', [TicketController::class, 'index'])
        ->name('user.tickets');

    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    Route::post('/tickets/{ticket}/reply', [TicketReplyController::class, 'store'])->name('tickets.reply');

    
});

/*Route::middleware(['auth','is_admin'])->prefix('admin')->group(function(){

    Route::get('/tickets', [TicketController::class,'adminIndex'])->name('admin.tickets');

     Route::post('/admin/tickets/{ticket}/update-status',
        [TicketController::class,'updateStatus'])
        ->name('tickets.updateStatus');

    Route::post('/tickets/{id}/status', [TicketController::class, 'changeStatus'])
    ->name('tickets.changeStatus');

});*/
Route::middleware(['auth','is_admin'])
    ->prefix('admin')
    ->group(function(){

    Route::get('/tickets',
        [TicketController::class,'adminIndex'])
        ->name('admin.tickets');

    Route::post('/tickets/{ticket}/update-status',
        [TicketController::class,'updateStatus'])
        ->name('tickets.updateStatus');

});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\CheckRole;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::post('ticket', [TicketController::class, 'store'])->name('ticket.store');
    Route::get('my-tickets', [TicketController::class, 'myTickets'])->name('ticket.mine');
});

// Admin/Staff routes
Route::middleware(CheckRole::class . ':admin,staff')->group(function () {

    // Trash routes
    Route::get('ticket/trash', [TicketController::class, 'trashView'])->name('ticket.trash');
    Route::get('ticket/trash/data', [TicketController::class, 'trashData'])->name('ticket.trash.data');
    Route::post('ticket/restore/{id}', [TicketController::class, 'restore'])->name('ticket.restore');
    Route::delete('ticket/delete-permanent/{id}', [TicketController::class, 'deletePermanent'])->name('ticket.deletePermanent');

    Route::resource('ticket', TicketController::class)->only([
        'index', 'show', 'update', 'destroy'
    ]);

});


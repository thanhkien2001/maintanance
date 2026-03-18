<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Technician\CustomerController;
use App\Http\Controllers\Technician\TicketController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/track', [TrackingController::class, 'index'])->name('track');
Route::match(['get', 'post'], '/track/search', [TrackingController::class, 'search'])->name('track.search');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Admin & Manager Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('parts', PartController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [ReportController::class, 'downloadCsv'])->name('reports.export');
        Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('activity-logs');
    });

    // Technician Routes
    Route::prefix('tech')->name('tech.')->group(function () {
        Route::get('/dashboard', function() { return redirect()->route('tech.tickets.index'); })->name('dashboard');
        Route::resource('customers', CustomerController::class);
        Route::resource('tickets', TicketController::class);
        Route::post('tickets/{ticket}/update-status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
        Route::post('tickets/{ticket}/add-part', [TicketController::class, 'addPart'])->name('tickets.add-part');
        Route::post('tickets/{ticket}/upload-image', [TicketController::class, 'uploadImage'])->name('tickets.upload-image');
        Route::delete('tickets/image/{image}', [TicketController::class, 'deleteImage'])->name('tickets.delete-image');
        Route::post('tickets/{ticket}/update-quote', [TicketController::class, 'updateQuote'])->name('tickets.update-quote');
        Route::post('tickets/{ticket}/confirm', [TicketController::class, 'confirmTicket'])->name('tickets.confirm');
        Route::get('tickets/{ticket}/print', [TicketController::class, 'print'])->name('tickets.print');
    });
});

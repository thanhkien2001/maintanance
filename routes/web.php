<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Technician\CustomerController;
use App\Http\Controllers\Technician\TicketController;
use App\Http\Controllers\Warranty\WarrantyController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;

// Public Routes
Route::get('/', [TrackingController::class, 'index'])->name('track');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::match(['get', 'post'], '/track/search', [TrackingController::class, 'search'])->name('track.search');
Route::post('/track/confirm/{id}', [TrackingController::class, 'confirmQuote'])->name('track.confirm');
Route::post('/track/rate/{id}', [TrackingController::class, 'rateTicket'])->name('track.rate');
Route::post('/track/note/{id}', [TrackingController::class, 'addNote'])->name('track.note');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Notifications (All internal staff)
    Route::get('/notifications/unread', [\App\Http\Controllers\NotificationController::class, 'getUnread'])->name('notifications.unread');
    Route::post('/notifications/mark-read/{id}', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markRead');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

    // Admin-only Routes (Admin system)
    Route::prefix('admin')->name('admin.')->middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/activity-logs', [ActivityController::class, 'index'])->name('activity-logs');
    });

    // Admin & Manager Routes
    Route::prefix('admin')->name('admin.')->middleware('role:Admin,Quản lý')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('parts', PartController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [ReportController::class, 'downloadCsv'])->name('reports.export');
        Route::get('/reports/inventory', [ReportController::class, 'downloadInventoryCsv'])->name('reports.inventory');
    });

    // Technician & Reception Staff Routes (all internal staff)
    Route::prefix('tech')->name('tech.')->middleware('role:Admin,Quản lý,Kỹ thuật viên,Nhân viên tiếp nhận')->group(function () {
        Route::get('/dashboard', function() { return redirect()->route('tech.tickets.index'); })->name('dashboard');
        Route::resource('customers', CustomerController::class);
        Route::resource('tickets', TicketController::class);
        Route::post('tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
        Route::post('tickets/{id}/add-part', [TicketController::class, 'addPart'])->name('tickets.add-part');
        Route::post('tickets/{id}/quote', [TicketController::class, 'updateQuote'])->name('tickets.update-quote');
        Route::post('tickets/{id}/confirm', [TicketController::class, 'confirmTicket'])->name('tickets.confirm');
        Route::post('tickets/{id}/upload-image', [TicketController::class, 'uploadImage'])->name('tickets.upload-image');
        Route::delete('tickets/image/{id}', [TicketController::class, 'deleteImage'])->name('tickets.delete-image');

        // Manager specific routes
        Route::middleware('role:Admin,Quản lý')->group(function () {
            Route::post('tickets/{id}/assign', [TicketController::class, 'assignTechnician'])->name('tickets.assign');
            Route::post('tickets/{id}/approve-quote', [TicketController::class, 'approveQuote'])->name('tickets.approve-quote');
            Route::post('tickets/part/{detailId}/approve', [TicketController::class, 'approvePart'])->name('tickets.approve-part');
        });
        Route::get('tickets/{ticket}/print', [TicketController::class, 'print'])->name('tickets.print');

        // Warranty Cards
        Route::resource('warranties', WarrantyController::class);
        Route::post('warranties/{warranty}/update-status', [WarrantyController::class, 'updateStatus'])->name('warranties.update-status');

        // Warranty Check API (AJAX)
        Route::get('/check-warranty', [WarrantyController::class, 'checkWarranty'])->name('check-warranty');
    });
});

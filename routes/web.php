<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminDeviceController;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\AdminAuthController;


// 🌐 Landing page & login
Route::get('/', fn() => view('landing'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 🔐 Seed user (testing)
Route::get('/seed-user', function () {
    User::firstOrCreate(
        ['email' => 'admin@example.com'],
        ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
    );

    User::firstOrCreate(
        ['email' => 'user@example.com'],
        ['name' => 'User', 'password' => Hash::make('password'), 'role' => 'user']
    );

    return 'Seed user berhasil!';
});



// 🧑‍💻 ROUTE USER
Route::middleware(['auth', RoleMiddleware::class . ':user'])->group(function () {

    // Dashboard user
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User devices & schedule
    Route::resource('devices', DeviceController::class);
    Route::resource('schedules', ScheduleController::class);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/refresh', [NotificationController::class, 'refresh'])->name('notifications.refresh');

    // Feeding
    Route::post('/feed', [FeedController::class, 'feedNow'])->name('feed.now');
    Route::post('/schedules/{schedule}/toggle', [ScheduleController::class, 'toggleStatus'])
        ->name('schedules.toggle');
});


// 🧠 ROUTE ADMIN
Route::prefix('admin')
    ->middleware(['auth', RoleMiddleware::class . ':admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Devices
        Route::resource('devices', AdminDeviceController::class);

        // CRUD Schedules
        Route::resource('schedules', AdminScheduleController::class);
        Route::post('schedules/{schedule}/run', [AdminScheduleController::class, 'run'])
            ->name('schedules.run');

        // CRUD Users
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

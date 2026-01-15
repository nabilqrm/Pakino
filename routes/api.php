<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\FeedLogController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ScheduleController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| DEVICES
|--------------------------------------------------------------------------
*/
Route::get('/devices', [DeviceController::class, 'index']);
Route::post('/devices', [DeviceController::class, 'store']);

/*
|--------------------------------------------------------------------------
| FEEDING
|--------------------------------------------------------------------------
*/
Route::post('/devices/{device}/feed', [FeedController::class, 'manualFeed']);
Route::get('/feed/logs', [FeedController::class, 'logs']);
Route::post('/feed-logs/update-status', [FeedLogController::class, 'updateStatus']);

/*
|--------------------------------------------------------------------------
| SCHEDULE
|--------------------------------------------------------------------------
*/
Route::get('/run-schedules', [ScheduleController::class, 'runScheduledFeeds']);

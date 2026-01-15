<?php

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\FeedLog;


Notification::create([
    'user_id' => Auth::id(),
    'device_id' => $device->id,
    'message' => "Pakan berhasil diberikan pada perangkat {$device->name}.",
    'type' => 'success',
]);

FeedLog::create([
    'device_id' => $device->id,
    'user_id' => Auth::id(),
    'amount' => $amount,
    'status' => $status,
    'message' => "Pakan berhasil diberikan pada perangkat {$device->name} sebanyak {$req->amount} gram.",
    'ran_at' => now(),
]);
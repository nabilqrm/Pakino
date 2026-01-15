<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Relasi ke devices
    public function devices()
    {
        return $this->hasMany(Device::class);
    }


    // Relasi ke FeedLog (opsional)
    public function feedLogs()
    {
        return $this->hasMany(FeedLog::class, 'user_id');
    }

    // Relasi ke Notification (custom table)
    public function notifications()
    {
        return $this->hasMany(\Illuminate\Notifications\DatabaseNotification::class, 'user_id');
    }
}

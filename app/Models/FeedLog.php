<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedLog extends Model
{
    use HasFactory;

    protected $fillable = [
    'device_id',
    'user_id',
    'amount',
    'status',
    'mode',
    'type',
    'ran_at',
];


    protected $dates = ['created_at'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function device() {
        return $this->belongsTo(Device::class);
    }
}

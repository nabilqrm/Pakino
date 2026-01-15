<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['device_id', 'user_id', 'time', 'amount', 'days', 'active'];



    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}

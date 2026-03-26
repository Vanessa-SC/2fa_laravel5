<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentAuthLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'status',
        'ip_address',
        'user_agent',
        'failed_attempts',
        'attempted_at',
    ];

    protected $dates = ['attempted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PendingPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'checkout_request_id',
        'phone',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
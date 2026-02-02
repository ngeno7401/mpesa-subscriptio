<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory;

    // Mass assignable fields
     protected $fillable = [
        'user_id',
        'amount',
        'status',
        'starts_at',
        'ends_at',
        'mpesa_receipt',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    // Cast these fields to Carbon instances
    protected $dates = [
        'starts_at',
        'ends_at'
    ];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

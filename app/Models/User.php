<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'age',
        'county',
        'town',
        'profile_photo',
        'password',
        'profile_visible',
        'is_admin',
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // User can have many subscriptions
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Convenience: get latest paid subscription
    public function latestPaidSubscription()
    {
        return $this->hasOne(Subscription::class)
                    ->where('status', 'paid')
                    ->latest('starts_at');
    }

    // User can have many images
    public function images()
    {
        return $this->hasMany(UserImage::class);
    }

    public function stories()
{
    return $this->hasMany(Story::class);
}

public function videos()
{
    return $this->hasMany(UserVideo::class);
}

// Add helper method to check if user has active paid subscription
public function hasActivePaidSubscription()
{
    return $this->subscriptions()
        ->where('status', 'paid')
        ->where('ends_at', '>', now())
        ->exists();
}



// In User.php model
public function services()
{
    return $this->hasMany(UserService::class)->orderBy('order');
}

}

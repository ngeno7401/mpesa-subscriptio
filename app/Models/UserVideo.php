<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserVideo extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'video_path', 'title', 'description', 'views'];

    protected $casts = [
        'views' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get current view count and increment it based on time elapsed
     */
    public function getCurrentViews()
    {
        // Get the base views from database
        $baseViews = $this->views ?? 0;
        
        // Calculate minutes since video was created
        $minutesSinceCreation = $this->created_at->diffInMinutes(now());
        
        // Calculate growth rate based on video age
        if ($minutesSinceCreation < 1440) {
            // First 24 hours: rapid growth (1-3 views every 5 minutes)
            $growthPer5Min = rand(1, 3);
        } elseif ($minutesSinceCreation < 10080) {
            // First week: moderate growth (1-2 views every 5 minutes)
            $growthPer5Min = rand(1, 2);
        } elseif ($minutesSinceCreation < 43200) {
            // First month: slow growth (0-1 views every 5 minutes)
            $growthPer5Min = rand(0, 1);
        } else {
            // Older videos: minimal growth (0-1 views every 10 minutes)
            $growthPer5Min = (rand(0, 1) && $minutesSinceCreation % 10 == 0) ? 1 : 0;
        }
        
        // Calculate total periods of 5 minutes
        $fiveMinutePeriods = floor($minutesSinceCreation / 5);
        
        // Calculate accumulated views
        $accumulatedViews = $fiveMinutePeriods * $growthPer5Min;
        
        // Add some randomness for realism (but keep it consistent per video)
        $videoSeed = $this->id * 17; // Use video ID as seed for consistency
        $randomBoost = ($videoSeed % 100) + rand(0, 20);
        
        // Total views = base + accumulated + random boost
        $totalViews = $baseViews + $accumulatedViews + $randomBoost;
        
        return max($totalViews, $baseViews); // Never go below base views
    }

    /**
     * Increment base views in database
     */
    public function incrementBaseViews($amount = 1)
    {
        $this->increment('views', $amount);
        return $this->views;
    }
}
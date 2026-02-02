<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';
    protected $description = 'Expire subscriptions that have ended';

    public function handle()
    {
        // Get subscriptions that ended
        $expiredSubscriptions = Subscription::where('ends_at', '<=', now())
            ->where('status', 'active')
            ->get();

        foreach ($expiredSubscriptions as $subscription) {
            // Update subscription status
            $subscription->update([
                'status' => 'expired'
            ]);

            // Hide user profile
            $subscription->user->update([
                'profile_visible' => false
            ]);

            $this->info("Expired subscription ID: {$subscription->id}");
        }

        $this->info('All expired subscriptions processed.');
    }
}


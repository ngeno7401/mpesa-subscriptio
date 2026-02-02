<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscription;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $status = $request->query('status'); // active, expired, or no_subscription filter

        // Get counts for filter buttons
        $totalUsers = User::count();
        $activeCount = User::whereHas('subscriptions', function ($q) {
            $q->where('status', 'paid')
              ->where('ends_at', '>', now());
        })->count();
        
        $expiredCount = User::whereHas('subscriptions', function ($q) {
            $q->where('status', 'paid')
              ->where('ends_at', '<=', now());
        })->count();
        
        $noSubscriptionCount = User::whereDoesntHave('subscriptions')->count();

        // Get users with their latest subscription
        $users = User::with(['subscriptions' => function($query) {
                $query->latest();
            }])
            ->when($status === 'active', function ($query) {
                // Show users with active (paid) subscriptions that haven't expired
                $query->whereHas('subscriptions', function ($q) {
                    $q->where('status', 'paid')
                      ->where('ends_at', '>', now());
                });
            })
            ->when($status === 'expired', function ($query) {
                // Show users with expired subscriptions
                $query->whereHas('subscriptions', function ($q) {
                    $q->where('status', 'paid')
                      ->where('ends_at', '<=', now());
                });
            })
            ->when($status === 'no_subscription', function ($query) {
                // Show users with no subscriptions at all
                $query->whereDoesntHave('subscriptions');
            })
            ->orderBy('created_at', 'desc') // Show newest users first
            ->get();

        return view('admin.dashboard', compact('users', 'status', 'totalUsers', 'activeCount', 'expiredCount', 'noSubscriptionCount'));
    }

    public function updateStatus(Request $request, Subscription $subscription)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'status' => 'required|in:paid,expired',
        ]);

        // Update subscription status
        $subscription->update([
            'status' => $request->status
        ]);

        // Control user profile visibility based on subscription status and expiry
        $isActive = $request->status === 'paid' && $subscription->ends_at > now();
        
        $subscription->user->update([
            'profile_visible' => $isActive
        ]);

        return redirect()->back()->with('success', 'Subscription status updated successfully.');
    }

    public function extendSubscription(Subscription $subscription, Request $request)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        // Extend subscription
        $subscription->update([
            'ends_at' => $subscription->ends_at->addDays($request->days),
            'status' => 'paid'
        ]);

        // Make profile visible
        $subscription->user->update(['profile_visible' => true]);

        return redirect()->back()->with('success', "Subscription extended by {$request->days} days.");
    }

    public function toggleProfileVisibility(User $user)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $user->update([
            'profile_visible' => !$user->profile_visible
        ]);

        $status = $user->profile_visible ? 'visible' : 'hidden';
        return redirect()->back()->with('success', "Profile is now {$status}.");
    }

    public function deleteUser(User $user)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete yourself!');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "User {$userName} deleted successfully.");
    }

    public function activateSubscription(User $user)
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        // Create new 7-day subscription
        Subscription::create([
            'user_id' => $user->id,
            'amount' => 5,
            'status' => 'paid',
            'starts_at' => now(),
            'ends_at' => now()->addDays(7),
            'mpesa_receipt' => 'ADMIN-' . strtoupper(uniqid()),
        ]);

        // Make profile visible
        $user->update(['profile_visible' => true]);

        return redirect()->back()->with('success', '7-day subscription activated for ' . $user->name);
    }
}
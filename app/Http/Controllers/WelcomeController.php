<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;


class WelcomeController extends Controller
{
    public function welcome(Request $request)
    {

        SEOMeta::setTitle('Find Local Services | ' . config('app.name'));
    SEOMeta::setDescription('nairobi escort');

        $query = User::query()
            // Only users with visible profiles
            ->where('profile_visible', 1)
            // Only users with PAID subscriptions
            ->whereHas('subscriptions', function ($q) {
                $q->where('status', 'paid');
            })
            // Load latest paid subscription + images + services
            ->with([
                'subscriptions' => function ($q) {
                    $q->where('status', 'paid')
                      ->latest('starts_at')
                      ->limit(1);
                },
                'images',
                'services' => function ($q) {
                    $q->orderBy('order');
                }
            ])
            // Order by most recent
            ->orderBy('created_at', 'desc');

        /* -------------------------
         | Filters (Gender removed)
         |-------------------------- */

        // Filter by county
        if ($request->filled('county')) {
            $query->where('county', 'LIKE', '%' . $request->county . '%');
        }

        // Filter by town
        if ($request->filled('town')) {
            $query->where('town', 'LIKE', '%' . $request->town . '%');
        }

        // Filter by specific user (from Free Videos page)
        if ($request->filled('user_id')) {
            $query->where('id', $request->user_id);
        }

        // Paginate with 21 items per page and preserve query string parameters
        $activeUsers = $query->paginate(21)->withQueryString();

        return view('welcome', compact('activeUsers'));
    }
}
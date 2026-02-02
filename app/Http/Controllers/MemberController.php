<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        // Get only users with active subscription
        $users = User::whereHas('subscription', function ($q) {
            $q->where('ends_at', '>', now());
        })->get();

        return view('members.index', compact('users'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Story;        
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;


class StoryController extends Controller
{


    public function index()
    {
SEOMeta::setTitle('nairobi escort | ' . config('app.name'));
    SEOMeta::setDescription('nairobi escort');

$stories = Story::with('user')->latest()->paginate(20);
        return view('stories.index', compact('stories'));
    }

    

 public function store(Request $request)
{
    // Validate input (hard enforcement)
    $validated = $request->validate([
        'title'   => 'required|string|max:150',
        'content' => 'required|string|max:200',
    ]);

    try {
        $story = Story::create([
            'user_id' => auth()->id(),
            'title'   => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Story published successfully.');
    } catch (\Throwable $e) {
        // Log the real error for debugging
        Log::error('Story creation failed', [
            'user_id' => auth()->id(),
            'error'   => $e->getMessage(),
        ]);

        // Show safe message to user
        return redirect()
            ->back()
            ->with('error', 'Unable to publish story. Please try again.');
    }
}
}

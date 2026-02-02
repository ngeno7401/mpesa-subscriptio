<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserVideo;

class MediaController extends Controller
{
    public function free()
    {
        // Fetch all videos with the user relationship
        $videos = UserVideo::with('user')->latest()->paginate(12);
        
        // Add current view counts to each video
        $videos->getCollection()->transform(function ($video) {
            $video->current_views = $video->getCurrentViews();
            return $video;
        });

        return view('media.free', compact('videos'));
    }

    public function recordView(Request $request, $id)
    {
        try {
            $video = UserVideo::findOrFail($id);
            
            // Get current view count
            $currentViews = $video->getCurrentViews();
            
            // Increment base views by 1 (actual user view)
            $video->incrementBaseViews(1);
            
            // Return incremented count
            return response()->json([
                'success' => true,
                'views' => $currentViews + 1
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Unable to process request'
            ], 500);
        }
    }
}
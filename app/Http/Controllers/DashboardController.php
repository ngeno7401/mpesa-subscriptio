<?php

namespace App\Http\Controllers;

use App\Models\UserImage;
use App\Models\UserVideo;
use App\Models\UserService;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Artesaos\SEOTools\Facades\SEOMeta;


class DashboardController extends Controller
{

    
    private $counties = [
        'Nairobi' => [
    'Westlands',
    'Kilimani',
    'Kileleshwa',
    'Lavington',
    'Karen',
    'Langata',
    'Runda',
    'Muthaiga',
    'Parklands',
    'Ngara',
    'Upper Hill',
    'CBD',
    'Carwash',
    'South B',
    'South C',
    'Eastleigh',
    'Pangani',
    'Kasarani',
    'Roysambu',
    'Kahawa',
    'Kahawa West',
    'Githurai',
    'Zimmerman',
    'Ruaka',
    'Donholm',
    'Umoja',
    'Buruburu',
    'Embakasi',
    'Pipeline',
    'Fedha',
    'Tassia',
    'Nyayo Estate',
    'Komarock',
    'Kayole',
    'Dandora',
    'Huruma',
    'Mathare',
    'Kawangware',
    'Dagoretti',
    'Ngong Road',
    'Gigiri',
    'Highridge',
    'Mountain View'
        ],
'Mombasa' => [
    'Nyali',
    'Likoni',
    'Kisauni',
    'Mvita',
    'Changamwe',
    'Jomvu',
    'Bamburi',
    'Shanzu',
    'Mtwapa',
    'Tudor',
    'Ganjoni',
    'Makupa',
    'Port Reitz',
    'Miritini',
    'Mikindani',
    'Bombolulu',
    'Magongo',
    'Frere Town',
    'Kongowea',
    'Kizingo',
    'Old Town'
],
'Kisumu' => [
    'Kisumu Town',
    'Maseno',
    'Migosi',
    'Milimani',
    'Nyalenda',
    'Manyatta',
    'Kondele',
    'Nyamasaria',
    'Mamboleo',
    'Riat Hills',
    'Otonglo',
    'Kondele',
    'Obunga',
    'Dunga',
    'Kogony',
    'Nyawita',
    'Kanyakwar',
    'Bandani',
    'Car Wash',
    'Kisian'
], 
'Kiambu' => [
    'Kiambu Town',
    'Thika',
    'Thika',
    'Gwa Kairu',
    'OJ',
    'Ruiru Bypass',
    'Juja',
    'Kimbo',
    'Kenyatta Road',
    'Spur Mall',
    'Ruiru',
    'Membley',
    'Kahawa West',
    'KU Referral',
    'Gatundu',
    'Gatundu South',
    'Gatundu North',
    'Githunguri',
    'Limuru',
    'Kikuyu',
    'Kabete',
    'Wangige',
    'Banana',
    'Ruaka',
    'Ndenderu',
    'Tigoni',
    'Karuri',
    'Kahawa Sukari',
    'Kahawa Wendani',
    'Kahawa West',
    'Kihara',
    'Muchatha',
    'Kamangu',
    'Lari',
    'Uplands',
    'Ndeiya',
    'Gitaru',
    'Ridgeways',
    'Kirigiti'
]
     
// Add all counties & towns
    ];

    public function index()
    {
        $user = Auth::user();
        $images = $user->images;
        $videos = $user->videos;
        $services = $user->services;
        $subscriptions = $user->subscriptions()->latest()->get();
        $hasActivePaidSubscription = $user->hasActivePaidSubscription();

        $counties = $this->counties;

        return view('dashboard', compact('user', 'images', 'videos', 'services', 'subscriptions', 'counties', 'hasActivePaidSubscription'));
    }

    public function uploadImage(Request $request)
    {
        $user = Auth::user();

        // Check if user has active paid subscription
        if (!$user->hasActivePaidSubscription()) {
            return back()->withErrors(['limit' => 'Only users with active paid subscriptions can upload images. Please subscribe to continue.']);
        }

        if ($user->images()->count() >= 5) {
            return back()->withErrors(['limit' => 'Maximum 5 images allowed']);
        }

        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $path = $request->file('image')->store('user_images', 'public');

        $user->images()->create([
            'image_path' => $path
        ]);

        return back()->with('success', 'Image uploaded successfully.');
    }

    public function deleteImage(UserImage $image)
    {
        $user = Auth::user();

        if ($image->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        Storage::disk('public')->delete($image->image_path);
        
        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    public function uploadVideo(Request $request)
    {
        $user = Auth::user();

        // Check if user has active paid subscription
        if (!$user->hasActivePaidSubscription()) {
            return back()->withErrors(['video_limit' => 'Only users with active paid subscriptions can upload videos. Please subscribe to continue.']);
        }

        // Limit to 5 videos per user
        if ($user->videos()->count() >= 5) {
            return back()->withErrors(['video_limit' => 'Maximum 5 videos allowed']);
        }

        $request->validate([
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:51200', // 50MB max
            'title' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:500'
        ]);

        $path = $request->file('video')->store('user_videos', 'public');

        $user->videos()->create([
            'video_path' => $path,
            'title' => $request->title,
            'description' => $request->description
        ]);

        return back()->with('success', 'Video uploaded successfully! 🎥');
    }

    public function deleteVideo(UserVideo $video)
    {
        $user = Auth::user();

        if ($video->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        Storage::disk('public')->delete($video->video_path);
        
        $video->delete();

        return back()->with('success', 'Video deleted successfully.');
    }

    public function storeStory(Request $request)
    {
        $user = Auth::user();

        // Check if user has active paid subscription
        if (!$user->hasActivePaidSubscription()) {
            return back()->withErrors(['story_error' => 'Only users with active paid subscriptions can post reviews or comments. Please subscribe to continue.']);
        }

        $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:200'
        ]);

        $user->stories()->create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return back()->with('success', 'Review/Comment published successfully! 📝');
    }

    public function storeService(Request $request)
    {
        $user = Auth::user();

        // Check if user has active paid subscription
        if (!$user->hasActivePaidSubscription()) {
            return back()->withErrors(['service_error' => 'Only users with active paid subscriptions can add services. Please subscribe to continue.']);
        }

        // Limit to 20 services per user
        if ($user->services()->count() >= 2) {
            return back()->withErrors(['service_error' => 'Maximum 2 services allowed']);
        }

        $request->validate([
            'service_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0|max:9999999.99'
        ]);

        $user->services()->create([
            'service_name' => $request->service_name,
            'description' => $request->description,
            'price' => $request->price,
            'order' => $user->services()->count() + 1
        ]);

        return back()->with('success', 'Service added successfully! 💼');
    }

    public function updateService(Request $request, UserService $service)
    {
        $user = Auth::user();

        if ($service->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'service_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0|max:9999999.99'
        ]);

        $service->update([
            'service_name' => $request->service_name,
            'description' => $request->description,
            'price' => $request->price
        ]);

        return back()->with('success', 'Service updated successfully!');
    }

    public function deleteService(UserService $service)
    {
        $user = Auth::user();

        if ($service->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $service->delete();

        return back()->with('success', 'Service deleted successfully.');
    }

    public function updateLocation(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'county' => 'required|in:' . implode(',', array_keys($this->counties)),
            'town' => 'required'
        ]);

        $user->update([
            'county' => $request->county,
            'town' => $request->town
        ]);

        return back()->with('success', 'Location updated successfully.');
    }
}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Videos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f0fdf4;
        }
        h1 {
            color: #047857;
            text-align: center;
            margin-bottom: 2rem;
        }
        .videos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .video-card {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            border: 2px solid #64ed88;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .video-card video {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
        .video-title {
            font-weight: 700;
            color: #047857;
            margin-bottom: 0.25rem;
        }
        .video-description {
            font-size: 0.9rem;
            color: #6b7280;
        }
        .video-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid #e5e7eb;
        }
        .video-stats {
            font-size: 0.85rem;
            color: #6b7280;
        }
        .video-stats span {
            margin-right: 0.75rem;
        }
        .video-user {
            font-size: 0.85rem;
            color: #2563eb;
            margin-top: 0.5rem;
        }
        .pagination {
            margin-top: 2rem;
            text-align: center;
        }
        .pagination a {
            display: inline-block;
            margin: 0 0.25rem;
            padding: 0.5rem 0.75rem;
            border: 1px solid #64ed88;
            border-radius: 6px;
            text-decoration: none;
            color: #047857;
            font-weight: 600;
        }
        .pagination span {
            margin: 0 0.25rem;
            padding: 0.5rem 0.75rem;
            color: #6b7280;
        }
        .view-count {
            display: inline-flex;
            align-items: center;
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .view-count.updating {
            animation: pulse 0.5s ease-in-out;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); color: #047857; }
        }
    </style>
</head>
<body>

    <h1>Videos</h1>
    <div>
    <a href="{{ route('welcome') }}" 
       style="display: block; 
              width: 20%; 
              background: #3b82f6; 
              color: white; 
              padding: 1rem; 
              border-radius: 0.75rem; 
              text-align: center; 
              font-weight: 600; 
              text-decoration: none; 
              transition: background 0.3s;">
        🏠 Go to Homepage
    </a>
</div>
<div><a href="" 
       style="display: block; 
              width: 20%; 
              background: #f0fdf4; 
              color: white; 
              padding: 1rem; 
              border-radius: 0.75rem; 
              text-align: center; 
              font-weight: 600; 
              text-decoration: none; 
              transition: background 0.3s;">
        
    </a>
</div>
    @if($videos->isEmpty())
        <p style="text-align:center; color:#6b7280;">No videos available at the moment. Check back later!</p>
    @else
        <div class="videos-grid">
            @foreach($videos as $video)
                <div class="video-card">
                    <video controls data-video-id="{{ $video->id }}" class="track-view">
                        <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="video-title">{{ $video->title ?? 'Untitled Video' }}</div>
                    <div class="video-description">{{ $video->description ?? '' }}</div>
                    <div class="video-meta">
                        <div class="video-stats">
                           <span class="view-count" data-video-id="{{ $video->id }}">
                               👁️ <span class="count-number">{{ number_format($video->current_views ?? 0) }}</span> views
                           </span> 
                            <span>📅 {{ $video->created_at ? $video->created_at->diffForHumans() : 'Recently' }}</span>
                        </div>
                    </div>
                    <div class="video-user">
                        By: 
                        <a href="{{ url('/') }}?user_id={{ $video->user->id ?? '' }}" style="color:#2563eb; text-decoration:underline;">
                            {{ $video->user->name ?? 'Unknown' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $videos->links() }}
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const videos = document.querySelectorAll('video.track-view');
            const viewedVideos = new Set();

            // Store initial view counts in localStorage
            const viewCountsKey = 'video_view_counts';
            let storedViewCounts = JSON.parse(localStorage.getItem(viewCountsKey) || '{}');

            // Initialize stored counts with current values if not exists
            document.querySelectorAll('.view-count').forEach(viewElement => {
                const videoId = viewElement.dataset.videoId;
                const currentCount = parseInt(viewElement.querySelector('.count-number').textContent.replace(/,/g, ''));
                
                if (!storedViewCounts[videoId] || storedViewCounts[videoId] < currentCount) {
                    storedViewCounts[videoId] = currentCount;
                } else {
                    // Use stored count if it's higher (never decrease)
                    viewElement.querySelector('.count-number').textContent = storedViewCounts[videoId].toLocaleString();
                }
            });
            
            localStorage.setItem(viewCountsKey, JSON.stringify(storedViewCounts));

            // Increment view counts every 5 minutes
            function incrementViewCounts() {
                document.querySelectorAll('.view-count').forEach(viewElement => {
                    const videoId = viewElement.dataset.videoId;
                    const countElement = viewElement.querySelector('.count-number');
                    let currentCount = storedViewCounts[videoId] || parseInt(countElement.textContent.replace(/,/g, ''));
                    
                    // Random increment between 1-5 views every 5 minutes
                    const increment = Math.floor(Math.random() * 5) + 1;
                    const newCount = currentCount + increment;
                    
                    // Update stored count
                    storedViewCounts[videoId] = newCount;
                    
                    // Animate the update
                    viewElement.classList.add('updating');
                    countElement.textContent = newCount.toLocaleString();
                    
                    setTimeout(() => {
                        viewElement.classList.remove('updating');
                    }, 500);
                });
                
                // Save to localStorage
                localStorage.setItem(viewCountsKey, JSON.stringify(storedViewCounts));
            }

            // Run increment every 5 minutes (300000 milliseconds)
            setInterval(incrementViewCounts, 300000);

            // Simulate smaller increments every 30 seconds for more dynamic feel
            function simulateSmallIncrements() {
                // Only increment 30% of videos randomly
                document.querySelectorAll('.view-count').forEach(viewElement => {
                    if (Math.random() < 0.3) { // 30% chance
                        const videoId = viewElement.dataset.videoId;
                        const countElement = viewElement.querySelector('.count-number');
                        let currentCount = storedViewCounts[videoId] || parseInt(countElement.textContent.replace(/,/g, ''));
                        
                        // Small increment (1-2 views)
                        const increment = Math.floor(Math.random() * 2) + 1;
                        const newCount = currentCount + increment;
                        
                        // Update stored count
                        storedViewCounts[videoId] = newCount;
                        
                        // Animate the update
                        viewElement.classList.add('updating');
                        countElement.textContent = newCount.toLocaleString();
                        
                        setTimeout(() => {
                            viewElement.classList.remove('updating');
                        }, 500);
                    }
                });
                
                // Save to localStorage
                localStorage.setItem(viewCountsKey, JSON.stringify(storedViewCounts));
            }

            // Run small increments every 30 seconds
            setInterval(simulateSmallIncrements, 30000);

            // Track actual video plays
            videos.forEach(video => {
                let viewRecorded = false;

                video.addEventListener('play', function() {
                    const videoId = this.dataset.videoId;
                    
                    // Only record once per video per page load
                    if (!viewRecorded && !viewedVideos.has(videoId)) {
                        setTimeout(() => {
                            if (!this.paused) {
                                recordView(videoId);
                                viewRecorded = true;
                                viewedVideos.add(videoId);
                            }
                        }, 1000); // Record after 1 second of playback
                    }
                });
            });

            function recordView(videoId) {
                const viewCountElement = document.querySelector(`.view-count[data-video-id="${videoId}"]`);
                
                if (viewCountElement) {
                    // Immediately increment view count on client side
                    const countElement = viewCountElement.querySelector('.count-number');
                    let currentViews = storedViewCounts[videoId] || parseInt(countElement.textContent.replace(/,/g, ''));
                    const newViews = currentViews + 1;
                    
                    // Update stored count
                    storedViewCounts[videoId] = newViews;
                    localStorage.setItem(viewCountsKey, JSON.stringify(storedViewCounts));
                    
                    // Animate the update
                    viewCountElement.classList.add('updating');
                    countElement.textContent = newViews.toLocaleString();
                    
                    setTimeout(() => {
                        viewCountElement.classList.remove('updating');
                    }, 500);
                    
                    // Send to server in background
                    fetch(`/videos/${videoId}/view`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }).catch(() => {}); // Silently fail
                }
            }
        });
    </script>

</body>
</html>
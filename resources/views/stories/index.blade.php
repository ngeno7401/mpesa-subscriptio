<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        /* HEADER */
        .header {
            background: white;
            padding: 2rem;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(100, 237, 136, 0.15);
            margin-bottom: 2rem;
            border: 2px solid #64ed88;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            font-size: 2rem;
        }

        .logo h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #166534;
            background: linear-gradient(135deg, #166534, #64ed88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .back-btn {
            text-decoration: none;
            font-weight: 600;
            color: #166534;
            background: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            border: 2px solid #64ed88;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: #64ed88;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(100, 237, 136, 0.3);
        }

        /* STORY CARDS */
        .stories-grid {
            display: grid;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .story-card {
            background: white;
            padding: 1.25rem;
            border-radius: 16px;
            border: 2px solid #d1fae5;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .story-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #64ed88, #22c55e);
        }

        .story-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(100, 237, 136, 0.2);
            border-color: #64ed88;
        }

        .story-header {
            margin-bottom: 1rem;
        }

        .story-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #166534;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .story-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.875rem;
            color: #6b7280;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .meta-divider {
            color: #d1d5db;
        }

        .story-content {
            color: #374151;
            line-height: 1.8;
            font-size: 1rem;
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 20px;
            border: 2px dashed #64ed88;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #166534;
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: #6b7280;
            font-size: 1rem;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            margin-top: 3rem;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(100, 237, 136, 0.1);
            border: 2px solid #d1fae5;
        }

        .pagination-btn {
            text-decoration: none;
            font-weight: 600;
            color: #166534;
            background: white;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            border: 2px solid #64ed88;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .pagination-btn:hover:not(.disabled) {
            background: #64ed88;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(100, 237, 136, 0.3);
        }

        .pagination-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
            padding: 0 1rem;
        }

        .page-number {
            font-weight: 700;
            color: #166534;
        }

        /* RESPONSIVE */
        @media (max-width: 640px) {
            body {
                padding: 1rem 0.75rem;
            }

            .header {
                padding: 1.5rem;
                border-radius: 16px;
            }

            .logo h1 {
                font-size: 1.5rem;
            }

            .story-card {
                padding: 1.5rem;
            }

            .story-title {
                font-size: 1.25rem;
            }

            .pagination {
                flex-direction: column;
                gap: 1rem;
            }

            .pagination-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="nav">
            <div class="logo">
                <span class="logo-icon">📚</span>
                <h1>Stories and Hooks</h1>
            </div>

            <a href="{{ url('/') }}" class="back-btn">
                <span>←</span>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </div>

    <!-- STORIES GRID -->
    <div class="stories-grid">
        @forelse($stories as $story)
            <div class="story-card">
                <div class="story-header">
                    <div class="story-title">{{ $story->title }}</div>
                    
                    <div class="story-meta">
                        <span class="meta-item">
                            <span>👤</span>
                            <span>{{ $story->user->name }}</span>
                        </span>
                        <span class="meta-divider">•</span>
                        <span class="meta-item">
                            <span>🕐</span>
                            <span>{{ $story->created_at->diffForHumans() }}</span>
                        </span>
                    </div>
                </div>

                <div class="story-content">
                    {{ $story->content }}
                </div>
            </div>
        @empty
            <div class="empty">
                <div class="empty-icon">📖</div>
                <div class="empty-title">No Stories Yet</div>
                <div class="empty-text">Be the first to share your story!</div>
            </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    @if(method_exists($stories, 'hasPages') && $stories->hasPages())
        <div class="pagination">
            @if ($stories->onFirstPage())
                <span class="pagination-btn disabled">
                    <span>←</span>
                    <span>Previous</span>
                </span>
            @else
                <a href="{{ $stories->previousPageUrl() }}" class="pagination-btn">
                    <span>←</span>
                    <span>Previous</span>
                </a>
            @endif

            <div class="pagination-info">
                Page <span class="page-number">{{ $stories->currentPage() }}</span> 
                of <span class="page-number">{{ $stories->lastPage() }}</span>
            </div>

            @if ($stories->hasMorePages())
                <a href="{{ $stories->nextPageUrl() }}" class="pagination-btn">
                    <span>Next</span>
                    <span>→</span>
                </a>
            @else
                <span class="pagination-btn disabled">
                    <span>Next</span>
                    <span>→</span>
                </span>
            @endif
        </div>
    @endif

</div>
</body>
</html>
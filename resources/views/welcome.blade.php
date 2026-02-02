<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            
            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: linear-gradient(135deg, #e8f8ee 0%, #f0fdf4 50%, #d1fae5 100%);
                min-height: 100vh;
                padding: 2rem;
                position: relative;
                overflow-x: hidden;
            }
            
            body::before {
                content: '';
                position: absolute;
                top: -20%;
                right: -10%;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(100, 237, 136, 0.2) 0%, transparent 70%);
                border-radius: 50%;
                animation: float 20s ease-in-out infinite;
            }
            
            body::after {
                content: '';
                position: absolute;
                bottom: -20%;
                left: -10%;
                width: 500px;
                height: 500px;
                background: radial-gradient(circle, rgba(52, 211, 153, 0.15) 0%, transparent 70%);
                border-radius: 50%;
                animation: float 25s ease-in-out infinite reverse;
            }
            
            @keyframes float {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(30px, 30px) scale(1.1); }
            }
            
            .container {
                max-width: 1200px;
                margin: 0 auto;
                position: relative;
                z-index: 1;
            }
            
            .nav-header {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                padding: 1rem 1.5rem;
                border-radius: 16px;
                margin-bottom: 2rem;
                display: flex;
                justify-content: flex-end;
                gap: 1rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
                border: 2px solid #d1fae5;
            }
            
            .nav-link {
                padding: 0.75rem 1.5rem;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            
            .nav-link-primary {
                background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
                color: white;
                border: 2px solid #64ed88;
                box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3);
            }
            
            .nav-link-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(100, 237, 136, 0.4);
            }
            
            .nav-link-secondary {
                color: #047857;
                border: 2px solid #d1fae5;
            }
            
            .nav-link-secondary:hover {
                border-color: #64ed88;
                background: #f0fdf4;
            }
            

            .subscriber-age {
    font-size: 0.95rem;
    font-weight: 600;
    color: #047857;
    margin: 0.25rem 0;
}

            .main-card {
                background: white;
                padding: 3rem;
                border-radius: 24px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                border: 3px solid #64ed88;
                position: relative;
                overflow: hidden;
            }
            
            .main-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 8px;
                background: linear-gradient(90deg, #64ed88 0%, #34d399 100%);
            }
            
            .page-title {
                color: #047857;
                font-size: 2.5rem;
                font-weight: 800;
                margin-bottom: 2rem;
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
            }
            
            .title-icon {
                font-size: 3rem;
            }
            
            .stats-bar {
                background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
                padding: 1.5rem;
                border-radius: 16px;
                margin-bottom: 2rem;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 2rem;
                border: 2px solid #64ed88;
            }
            
            .stat-item {
                text-align: center;
            }
            
            .stat-value {
                font-size: 2.5rem;
                font-weight: 900;
                color: #047857;
                line-height: 1;
            }
            
            .stat-label {
                color: #6b7280;
                font-size: 0.875rem;
                font-weight: 600;
                margin-top: 0.5rem;
            }
            
            .empty-state {
                text-align: center;
                padding: 4rem 2rem;
            }
            
            .empty-icon {
                font-size: 5rem;
                margin-bottom: 1.5rem;
                opacity: 0.5;
            }
            
            .empty-text {
                color: #6b7280;
                font-size: 1.25rem;
                font-weight: 600;
            }
            
            .subscribers-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 1.5rem;
            }
            
            .subscriber-card {
                background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
                padding: 1.75rem;
                border-radius: 16px;
                border: 3px solid #d1fae5;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                cursor: pointer;
            }
            
            .subscriber-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 24px rgba(100, 237, 136, 0.3);
                border-color: #64ed88;
            }
            
            .subscriber-card::before {
                content: '✓';
                position: absolute;
                top: 1rem;
                right: 1rem;
                background: #64ed88;
                color: white;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 900;
                font-size: 1rem;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }
            
            .profile-section {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1.25rem;
            }
            
            .profile-photo {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                object-fit: cover;
                border: 4px solid #64ed88;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                cursor: zoom-in;
                transition: all 0.3s ease;
            }
            
            .profile-photo:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 12px rgba(100, 237, 136, 0.3);
            }
            
            .profile-initial {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 2rem;
                font-weight: 900;
                border: 4px solid #64ed88;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            
            .profile-info {
                flex: 1;
            }
            
            .subscriber-name {
                color: #047857;
                font-size: 1.4rem;
                font-weight: 800;
                margin-bottom: 0.25rem;
            }
            
            .subscriber-location {
                color: #6b7280;
                font-size: 0.875rem;
                font-weight: 600;
            }
            
            .phone-section {
                margin-top: 0.75rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            
            .phone-number {
                color: #047857;
                font-weight: 700;
                font-size: 0.95rem;
            }
            
            .contact-buttons {
                display: flex;
                gap: 0.5rem;
            }
            
            .contact-btn {
                padding: 0.4rem 0.75rem;
                border-radius: 8px;
                text-decoration: none;
                font-size: 0.75rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            
            .call-btn {
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                color: white;
                border-color: #3b82f6;
            }
            
            .call-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4);
            }
            
            .whatsapp-btn {
                background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
                color: white;
                border-color: #25D366;
            }
            
            .whatsapp-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(37, 211, 102, 0.4);
            }
            
            .info-grid {
                display: grid;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }
            
            .info-item {
                background: rgba(100, 237, 136, 0.1);
                padding: 0.75rem;
                border-radius: 8px;
                border-left: 3px solid #64ed88;
            }
            
            .info-label {
                color: #6b7280;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                margin-bottom: 0.25rem;
            }
            
            .info-value {
                color: #047857;
                font-size: 1rem;
                font-weight: 700;
            }
            
            .status-badge {
                display: inline-block;
                padding: 0.375rem 0.875rem;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 700;
            }
            
            .status-paid {
                background: #64ed88;
                color: white;
            }
            
            .status-pending {
                background: #fbbf24;
                color: white;
            }
            
            .images-preview {
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 2px solid #e5e7eb;
            }
            
            .action-buttons {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 0.75rem;
            }
            
            .view-pictures-btn,
            .view-services-btn {
                padding: 0.875rem 1rem;
                border-radius: 12px;
                border: 2px solid #64ed88;
                background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
                color: #047857;
                font-weight: 700;
                font-size: 0.9rem;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                transition: all 0.3s ease;
            }
            
            .view-pictures-btn:hover,
            .view-services-btn:hover {
                background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(100, 237, 136, 0.3);
            }
            
            .view-services-btn {
                border-color: #3b82f6;
            }
            
            .view-services-btn:hover {
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            }
            
            .images-count {
                background: #64ed88;
                color: white;
                padding: 0.25rem 0.75rem;
                border-radius: 16px;
                font-size: 0.875rem;
                font-weight: 800;
            }
            
            /* Modal Styles */
            .modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.95);
                align-items: center;
                justify-content: center;
            }
            
            .modal.active {
                display: flex;
            }
            
            .modal-gallery-info {
                position: absolute;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(0, 0, 0, 0.7);
                color: white;
                padding: 0.75rem 1.5rem;
                border-radius: 24px;
                font-weight: 600;
                font-size: 0.95rem;
                backdrop-filter: blur(10px);
            }
            
            .modal-content {
                position: relative;
                max-width: 90%;
                max-height: 90%;
            }
            
            .modal-image {
                max-width: 100%;
                max-height: 90vh;
                border-radius: 8px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            }
            
            .modal-close {
                position: absolute;
                top: -40px;
                right: 0;
                color: white;
                font-size: 2.5rem;
                font-weight: bold;
                cursor: pointer;
                background: rgba(0, 0, 0, 0.5);
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                transition: all 0.3s ease;
            }
            
            .modal-close:hover {
                background: rgba(100, 237, 136, 0.8);
                transform: rotate(90deg);
            }
            
            .modal-nav {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(0, 0, 0, 0.5);
                color: white;
                padding: 1rem;
                cursor: pointer;
                font-size: 2rem;
                border-radius: 50%;
                width: 50px;
                height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
            }
            
            .modal-nav:hover {
                background: rgba(100, 237, 136, 0.8);
            }
            
            .modal-prev {
                left: -60px;
            }
            
            .modal-next {
                right: -60px;
            }
            
            @media (max-width: 768px) {
                body { padding: 1rem; }
                .main-card { padding: 1.5rem; }
                .page-title { font-size: 1.75rem; }
                .subscribers-grid { grid-template-columns: 1fr; }
                .stats-bar { flex-direction: column; gap: 1rem; }
                .modal-nav { display: none; }
                .contact-buttons { flex-wrap: wrap; }
            }
/* Pagination Styles */
            .pagination-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                border-radius: 10px;
                font-weight: 700;
                text-decoration: none;
                transition: all 0.3s ease;
                border: 2px solid #64ed88;
                background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
                color: #047857;
                cursor: pointer;
            }
            
            .pagination-btn:hover {
                background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(100, 237, 136, 0.3);
            }
            
            .pagination-disabled {
                opacity: 0.5;
                cursor: not-allowed;
                pointer-events: none;
            }
            
            .pagination-info {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                border-radius: 10px;
                font-weight: 700;
                background: rgba(100, 237, 136, 0.1);
                color: #047857;
                border: 2px solid #d1fae5;
            }

            /* Services Modal Specific Styles */
#servicesModal .modal-content {
    background: transparent;
}

#servicesModal .modal-close {
    top: -50px;
    right: -10px;
}

@media (max-width: 768px) {
    #servicesModal .modal-content {
        max-width: 95% !important;
    }
    
    #servicesModal .modal-close {
        top: -45px;
        right: 5px;
    }
}
            
        </style>
    </head>
    <body>
        <div class="container">
            @if (Route::has('login'))
               <nav class="nav-header">
    <a href="{{ route('stories.index') }}" class="nav-link nav-link-secondary">
        📖 Reviews
    </a>

    <a href="{{ route('blogs.index') }}" class="nav-link nav-link-secondary">
        📝 Blogs
    </a>

    <a href="{{ route('search.index') }}" class="nav-link nav-link-secondary">
        🔍 Search
    </a>

    <a href="{{ route('media.free') }}" class="nav-link nav-link-secondary">
        🎥 Videos
    </a>

    @auth
        <a href="{{ url('/dashboard') }}" class="nav-link nav-link-primary">
            🏠 Dashboard
        </a>
    @else
        <a href="{{ route('login') }}" class="nav-link nav-link-secondary">
            🔐 Log in
        </a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="nav-link nav-link-primary">
                ✨ Register
            </a>
        @endif
    @endauth
</nav>

            @endif

            <div class="main-card">
                

                @if(!$activeUsers->isEmpty())
                    <div class="stats-bar">
                        <div class="stat-item">
                            <div class="stat-value">{{ $activeUsers->count() }}</div>
                            <div class="stat-label">Total Active</div>
                        </div>
                        
                    </div>
                @endif

<!-- Filters -->
<form method="GET" action="{{ url()->current() }}" style="margin-bottom: 2rem;">
    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 1.5rem;
        border-radius: 16px;
        border: 2px solid #64ed88;
    ">
        <!-- Gender 
        <div>
            <label style="font-weight: 700; color: #047857;">Gender</label>
            <select name="gender" style="width:100%; padding:0.6rem; border-radius:8px;">
                <option value="">All</option>
                <option value="male" {{ request('gender')=='male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ request('gender')=='female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>
-->
        <!-- County -->
        <div>
            <label style="font-weight: 700; color: #047857;">County</label>
            <input type="text" name="county" value="{{ request('county') }}"
                   placeholder="e.g Nairobi"
                   style="width:100%; padding:0.6rem; border-radius:8px;">
        </div>

        <!-- Town -->
        <div>
            <label style="font-weight: 700; color: #047857;">Town</label>
            <input type="text" name="town" value="{{ request('town') }}"
                   placeholder="e.g Westlands"
                   style="width:100%; padding:0.6rem; border-radius:8px;">
        </div>

        <!-- Buttons -->
        <div style="display:flex; gap:0.5rem; align-items:flex-end;">
            <button type="submit"
                style="
                    flex:1;
                    padding:0.7rem;
                    border-radius:10px;
                    background:#64ed88;
                    color:white;
                    font-weight:800;
                    border:none;
                    cursor:pointer;">
                Apply
            </button>

            <a href="{{ url()->current() }}"
               style="
                    flex:1;
                    text-align:center;
                    padding:0.7rem;
                    border-radius:10px;
                    border:2px solid #64ed88;
                    color:#047857;
                    font-weight:800;
                    text-decoration:none;">
                Reset
            </a>
        </div>
    </div>
</form>


                @if($activeUsers->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">😴</div>
                        <p class="empty-text">No active subscribers at the moment.</p>
                        <p style="color: #9ca3af; margin-top: 1rem; font-size: 0.875rem;">
                            Check back later or encourage users to subscribe!
                        </p>
                    </div>
                @else
                    <div class="subscribers-grid">
                        @foreach($activeUsers as $user)
                            <div class="subscriber-card">
                                <!-- Profile Section -->
                                <div class="profile-section">
                                    @if($user->profile_photo)
                                        <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                                             alt="{{ $user->name }}" 
                                             class="profile-photo"
                                             onclick="openProfileModal('{{ asset('storage/' . $user->profile_photo) }}')">
                                    @else
                                        <div class="profile-initial">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    
                                    <div class="profile-info">
                                        <h3 class="subscriber-name">{{ $user->name }}</h3>
                                        <p class="subscriber-location">
                                            📍 {{ $user->town ?? 'N/A' }}, {{ $user->county ?? 'N/A' }}
                                        </p>

                                        {{-- Age --}}
    @if($user->age)
        <p class="subscriber-age">
            🎂 {{ $user->age }} years old
        </p>
    @endif
                                        @if($user->phone)
                                            <div class="phone-section">
                                                <span class="phone-number">📞 {{ $user->phone }}</span>
                                            </div>
                                            <div class="contact-buttons">
                                                <a href="tel:{{ $user->phone }}" class="contact-btn call-btn">
                                                    📞 Call
                                                </a>
                                               @php
    $phone = preg_replace('/\D/', '', $user->phone);

    // Normalize to Kenya format (254XXXXXXXXX)
    if (str_starts_with($phone, '0')) {
        $phone = '254' . substr($phone, 1);
    } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
        $phone = '254' . $phone;
    } elseif (str_starts_with($phone, '254')) {
        // already correct
    } else {
        $phone = null;
    }
@endphp

@if($phone)
    <a href="https://wa.me/{{ $phone }}" 
       target="_blank" 
       class="contact-btn whatsapp-btn">
        💬 WhatsApp
    </a>
@endif

                                            </div>
                                        @endif
                                    </div>
                                </div>


                                <!-- Action Buttons -->
<div class="images-preview">
    <div class="action-buttons">
        @if($user->images->isNotEmpty())
            <button onclick="openModal({{ $user->id }}, 0)" class="view-pictures-btn">
                📸 Pictures
                <span class="images-count">{{ $user->images->count() }}</span>
            </button>
        @else
            <button class="view-pictures-btn" style="opacity: 0.5; cursor: not-allowed;" disabled>
                📸 Pictures
                <span class="images-count">0</span>
            </button>
        @endif
        
        <button onclick="viewServices({{ $user->id }})" class="view-services-btn">
            💼 Services
        </button>
    </div>
</div>

                                
                            </div>
                        @endforeach
                    </div>
              @endif

                <!-- Pagination Links -->
                @if($activeUsers->hasPages())
                    <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 1rem;">
                        @if ($activeUsers->onFirstPage())
                            <span class="pagination-btn pagination-disabled">
                                ← Previous
                            </span>
                        @else
                            <a href="{{ $activeUsers->previousPageUrl() }}" class="pagination-btn">
                                ← Previous
                            </a>
                        @endif

                        <span class="pagination-info">
                            Page {{ $activeUsers->currentPage() }} of {{ $activeUsers->lastPage() }}
                        </span>

                        @if ($activeUsers->hasMorePages())
                            <a href="{{ $activeUsers->nextPageUrl() }}" class="pagination-btn">
                                Next →
                            </a>
                        @else
                            <span class="pagination-btn pagination-disabled">
                                Next →
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Image Modal -->
        <div id="imageModal" class="modal">
            <div class="modal-content">
                <span class="modal-close" onclick="closeModal()">&times;</span>
                <span class="modal-nav modal-prev" onclick="navigateImage(-1)">‹</span>
                <img id="modalImage" src="" class="modal-image" alt="Full size image">
                <span class="modal-nav modal-next" onclick="navigateImage(1)">›</span>
                <div class="modal-gallery-info">
                    <span id="modalImageCounter"></span>
                </div>
            </div>
        </div>

        <!-- Profile Photo Modal -->
        <div id="profileModal" class="modal">
            <div class="modal-content">
                <span class="modal-close" onclick="closeProfileModal()">&times;</span>
                <img id="profileModalImage" src="" class="modal-image" alt="Profile photo">
            </div>
        </div>

<!-- Services Modal -->
<div id="servicesModal" class="modal">
    <div class="modal-content" style="max-width: 600px; width: 90%;">
        <span class="modal-close" onclick="closeServicesModal()">&times;</span>
        <div style="background: white; padding: 2rem; border-radius: 16px; max-height: 80vh; overflow-y: auto;">
            <h2 style="color: #047857; font-size: 1.75rem; font-weight: 800; margin-bottom: 1.5rem; text-align: center;">
                💼 Available Services
            </h2>
            <div id="servicesContent" style="display: grid; gap: 0.75rem;">
                <!-- Services will be populated here by JavaScript -->
            </div>
        </div>
    </div>
</div>
        

        <script>
            // Store all user images data
            const userImages = {
                @foreach($activeUsers as $user)
                    @if($user->images->isNotEmpty())
                        {{ $user->id }}: [
                            @foreach($user->images as $image)
                                "{{ asset('storage/' . $image->image_path) }}"{{ !$loop->last ? ',' : '' }}
                            @endforeach
                        ],
                    @endif
                @endforeach
            };

            let currentUserId = null;
            let currentImageIndex = 0;

            function openModal(userId, imageIndex) {
                currentUserId = userId;
                currentImageIndex = imageIndex;
                updateModalImage();
                document.getElementById('imageModal').classList.add('active');
            }

            function closeModal() {
                document.getElementById('imageModal').classList.remove('active');
            }

            function navigateImage(direction) {
                if (!currentUserId || !userImages[currentUserId]) return;
                
                const images = userImages[currentUserId];
                currentImageIndex = (currentImageIndex + direction + images.length) % images.length;
                updateModalImage();
            }

            function updateModalImage() {
                if (!currentUserId || !userImages[currentUserId]) return;
                
                const images = userImages[currentUserId];
                document.getElementById('modalImage').src = images[currentImageIndex];
                document.getElementById('modalImageCounter').textContent = `${currentImageIndex + 1} / ${images.length}`;
            }

            // Profile photo modal functions
            function openProfileModal(imageSrc) {
                document.getElementById('profileModalImage').src = imageSrc;
                document.getElementById('profileModal').classList.add('active');
            }

            function closeProfileModal() {
                document.getElementById('profileModal').classList.remove('active');
            }

            // Close modal on escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeModal();
                    closeProfileModal();
                } else if (event.key === 'ArrowLeft') {
                    navigateImage(-1);
                } else if (event.key === 'ArrowRight') {
                    navigateImage(1);
                }
            });

            // Close modal when clicking outside the image
            document.getElementById('imageModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeModal();
                }
            });

            document.getElementById('profileModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeProfileModal();
                }
            });

            // Services data structure from user_services relationship
const userServices = {
    @foreach($activeUsers as $user)
        {{ $user->id }}: {
            name: "{{ $user->name }}",
            services: [
                @foreach($user->services as $service)
                {
                    name: "{{ $service->service_name }}",
                    description: "{{ $service->description ?? '' }}",
                    price: {{ $service->price ? '"' . number_format($service->price, 2) . '"' : 'null' }}
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        },
    @endforeach
};

function viewServices(userId) {
    const userData = userServices[userId];
    if (!userData) return;
    
    const servicesContent = document.getElementById('servicesContent');
    
    if (userData.services.length === 0) {
        servicesContent.innerHTML = `
            <div style="text-align: center; padding: 2rem; color: #6b7280;">
                <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;">📋</div>
                <p style="font-weight: 600;">No services listed yet</p>
            </div>
        `;
    } else {
        servicesContent.innerHTML = userData.services.map(service => `
            <div style="
                background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
                padding: 1.25rem;
                border-radius: 12px;
                border-left: 4px solid #64ed88;
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 4px 12px rgba(100, 237, 136, 0.3)'" 
               onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                    <h3 style="color: #047857; font-weight: 800; font-size: 1.1rem; margin: 0;">
                        ${service.name}
                    </h3>
                    ${service.price ? `
                        <span style="
                            background: #64ed88;
                            color: white;
                            padding: 0.25rem 0.75rem;
                            border-radius: 20px;
                            font-weight: 700;
                            font-size: 0.875rem;
                            white-space: nowrap;
                        ">
                            KSh ${service.price}
                        </span>
                    ` : ''}
                </div>
                
                ${service.description ? `
                    <p style="color: #6b7280; font-size: 0.9rem; margin: 0; line-height: 1.5;">
                        ${service.description}
                    </p>
                ` : ''}
            </div>
        `).join('');
    }
    
    document.getElementById('servicesModal').classList.add('active');
}

function closeServicesModal() {
    document.getElementById('servicesModal').classList.remove('active');
}

// Update the escape key listener to include services modal
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
        closeProfileModal();
        closeServicesModal();
    } else if (event.key === 'ArrowLeft') {
        navigateImage(-1);
    } else if (event.key === 'ArrowRight') {
        navigateImage(1);
    }
});

// Close services modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const servicesModal = document.getElementById('servicesModal');
    if (servicesModal) {
        servicesModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closeServicesModal();
            }
        });
    }
});
        </script>
    </body>
</html>
</body>
</html>
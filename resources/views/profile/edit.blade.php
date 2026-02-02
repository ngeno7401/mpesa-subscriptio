<style>
    .profile-page-container {
        background: linear-gradient(135deg, #e8f8ee 0%, #f0fdf4 50%, #d1fae5 100%);
        min-height: 100vh;
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    
    .profile-page-container::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(100, 237, 136, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 20s ease-in-out infinite;
    }
    
    .profile-page-container::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.12) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 25s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        50% {
            transform: translate(30px, 30px) scale(1.1);
        }
    }
    
    .profile-header {
        background: linear-gradient(135deg, #64ed88 0%, #4ade80 100%);
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(100, 237, 136, 0.3);
        margin-bottom: 2.5rem;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .profile-header-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .profile-icon {
        background: white;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .profile-header-title {
        font-size: 2rem;
        font-weight: 800;
        color: white;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .profile-content-wrapper {
        max-width: 80rem;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    .profile-cards-container {
        display: grid;
        gap: 2rem;
    }
    
    .profile-card {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 3px solid #d1fae5;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .profile-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #64ed88 0%, #34d399 100%);
    }
    
    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(100, 237, 136, 0.2);
        border-color: #64ed88;
    }
    
    .profile-card-inner {
        max-width: 42rem;
    }
    
    .card-number {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 800;
        box-shadow: 0 4px 8px rgba(100, 237, 136, 0.3);
    }
    
    .profile-breadcrumb {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 2px solid #d1fae5;
    }
    
    .breadcrumb-item {
        color: #6b7280;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .breadcrumb-separator {
        color: #64ed88;
    }
    
    .breadcrumb-current {
        color: #047857;
        font-weight: 700;
    }
    
    .profile-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 2rem;
        background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%);
        border-radius: 16px;
        border: 2px solid #64ed88;
    }
    
    .stat-card {
        text-align: center;
        padding: 1.5rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: #6b7280;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .stat-value {
        color: #047857;
        font-size: 1.5rem;
        font-weight: 800;
    }
    
    .dark .profile-card {
        background: #1f2937;
        border-color: #374151;
    }
    
    .dark .profile-breadcrumb {
        background: rgba(31, 41, 55, 0.9);
        border-color: #374151;
    }
    
    .dark .breadcrumb-item {
        color: #9ca3af;
    }
    
    .dark .breadcrumb-current {
        color: #64ed88;
    }
    
    .dark .stat-card {
        background: #111827;
    }
    
    .dark .stat-label {
        color: #9ca3af;
    }
    
    .dark .stat-value {
        color: #64ed88;
    }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="profile-header">
            <div class="profile-header-content">
                <div class="profile-icon">
                    👤
                </div>
                <h2 class="profile-header-title">
                    {{ __('Profile') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="profile-page-container">
        <div class="profile-content-wrapper">
            
            <!-- Breadcrumb -->
            <div class="profile-breadcrumb">
                <span class="breadcrumb-item">
                    🏠 Home
                </span>
                <span class="breadcrumb-separator">›</span>
                <span class="breadcrumb-item breadcrumb-current">
                    👤 Profile Settings
                </span>
            </div>

            <!-- Profile Stats -->
            <div class="profile-stats">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-label">Account Status</div>
                    <div class="stat-value">Active</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🔒</div>
                    <div class="stat-label">Security Level</div>
                    <div class="stat-value">High</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✉️</div>
                    <div class="stat-label">Email Status</div>
                    <div class="stat-value">Verified</div>
                </div>
            </div>

            <!-- Profile Cards -->
            <div class="profile-cards-container">
                
                <!-- Profile Information Card -->
                <div class="profile-card">
                    <div class="card-number">1</div>
                    <div class="profile-card-inner">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Update Password Card -->
                <div class="profile-card">
                    <div class="card-number">2</div>
                    <div class="profile-card-inner">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Delete Account Card -->
                <div class="profile-card" style="border-color: #fecaca;">
                    <div class="card-number" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">3</div>
                    <div class="profile-card-inner">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>

            <!-- Help Section -->
            <div style="margin-top: 3rem; padding: 2rem; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 16px; border: 2px solid #d1fae5; text-align: center;">
                <h3 style="color: #047857; font-size: 1.5rem; font-weight: 800; margin-bottom: 1rem;">
                    💡 Need Help?
                </h3>
                <p style="color: #6b7280; margin-bottom: 1.5rem;">
                    If you need assistance with your profile settings, our support team is here to help.
                </p>
                <button style="background: linear-gradient(135deg, #64ed88 0%, #34d399 100%); color: white; padding: 0.875rem 2rem; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3); transition: all 0.3s ease;">
                    📧 Contact Support
                </button>
            </div>

        </div>
    </div>
</x-app-layout>
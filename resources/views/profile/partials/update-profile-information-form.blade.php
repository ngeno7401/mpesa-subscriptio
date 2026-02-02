<style>
    .profile-section {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 3px solid #d1fae5;
        transition: all 0.3s ease;
    }
    
    .profile-section:hover {
        box-shadow: 0 15px 40px rgba(100, 237, 136, 0.2);
        transform: translateY(-5px);
    }
    
    .profile-header {
        border-bottom: 3px solid #64ed88;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .profile-title {
        color: #047857;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .profile-subtitle {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.6;
    }
    
    .form-field {
        margin-bottom: 1.75rem;
    }
    
    .field-label {
        display: block;
        font-weight: 700;
        color: #047857;
        margin-bottom: 0.75rem;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .field-input {
        border: 3px solid #d1fae5;
        padding: 0.875rem 1.125rem;
        width: 100%;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #f9fafb;
    }
    
    .field-input:focus {
        outline: none;
        border-color: #64ed88;
        box-shadow: 0 0 0 4px rgba(100, 237, 136, 0.15);
        background: white;
        transform: scale(1.01);
    }
    
    .field-error {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .verification-alert {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 2px solid #f59e0b;
        padding: 1.25rem;
        border-radius: 12px;
        margin-top: 1rem;
    }
    
    .verification-text {
        color: #92400e;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        font-weight: 600;
    }
    
    .verification-button {
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.875rem;
        box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3);
    }
    
    .verification-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(100, 237, 136, 0.4);
    }
    
    .success-message {
        background: #d1fae5;
        color: #065f46;
        padding: 0.875rem 1.125rem;
        border-radius: 10px;
        margin-top: 0.75rem;
        border-left: 4px solid #64ed88;
        font-weight: 600;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 12px rgba(100, 237, 136, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(100, 237, 136, 0.5);
        background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
    }
    
    .btn-save:active {
        transform: translateY(0);
    }
    
    .saved-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #d1fae5;
        color: #065f46;
        padding: 0.75rem 1.25rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .form-actions {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px dashed #d1fae5;
    }
    
    .dark .profile-section {
        background: #1f2937;
        border-color: #374151;
    }
    
    .dark .profile-title {
        color: #64ed88;
    }
    
    .dark .profile-subtitle {
        color: #9ca3af;
    }
    
    .dark .field-label {
        color: #64ed88;
    }
    
    .dark .field-input {
        background: #111827;
        border-color: #374151;
        color: #f3f4f6;
    }
    
    .dark .field-input:focus {
        background: #1f2937;
    }
</style>

<section class="profile-section">
    <header class="profile-header">
        <h2 class="profile-title">
            <span style="font-size: 2rem;">👤</span>
            {{ __('Profile Information') }}
        </h2>

        <p class="profile-subtitle">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-field">
            <label for="name" class="field-label">
                <span>📝</span>
                {{ __('Name') }}
            </label>
            <input 
                id="name" 
                name="name" 
                type="text" 
                class="field-input" 
                value="{{ old('name', $user->name) }}" 
                required 
                autofocus 
                autocomplete="name"
            />
            @if($errors->get('name'))
                <div class="field-error">
                    <span>⚠️</span>
                    <span>{{ $errors->first('name') }}</span>
                </div>
            @endif
        </div>

        <div class="form-field">
            <label for="email" class="field-label">
                <span>✉️</span>
                {{ __('Email') }}
            </label>
            <input 
                id="email" 
                name="email" 
                type="email" 
                class="field-input" 
                value="{{ old('email', $user->email) }}" 
                required 
                autocomplete="username"
            />
            @if($errors->get('email'))
                <div class="field-error">
                    <span>⚠️</span>
                    <span>{{ $errors->first('email') }}</span>
                </div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verification-alert">
                    <p class="verification-text">
                        ⚠️ {{ __('Your email address is unverified.') }}
                    </p>

                    <button type="button" form="send-verification" class="verification-button">
                        📧 {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="success-message">
                            <span>✅</span>
                            <span>{{ __('A new verification link has been sent to your email address.') }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                💾 {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="saved-indicator"
                >
                    <span>✓</span>
                    <span>{{ __('Saved Successfully!') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
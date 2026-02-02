<style>
    .password-section {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 3px solid #d1fae5;
        transition: all 0.3s ease;
    }
    
    .password-section:hover {
        box-shadow: 0 15px 40px rgba(100, 237, 136, 0.2);
        transform: translateY(-5px);
    }
    
    .password-header {
        border-bottom: 3px solid #64ed88;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .password-title {
        color: #047857;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .password-subtitle {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.6;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .password-form-field {
        margin-bottom: 1.75rem;
        position: relative;
    }
    
    .password-label {
        display: block;
        font-weight: 700;
        color: #047857;
        margin-bottom: 0.75rem;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .password-input-wrapper {
        position: relative;
    }
    
    .password-input {
        border: 3px solid #d1fae5;
        padding: 0.875rem 1.125rem;
        padding-right: 3rem;
        width: 100%;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #f9fafb;
    }
    
    .password-input:focus {
        outline: none;
        border-color: #64ed88;
        box-shadow: 0 0 0 4px rgba(100, 237, 136, 0.15);
        background: white;
        transform: scale(1.01);
    }
    
    .password-strength-indicator {
        margin-top: 0.5rem;
        padding: 0.625rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        display: none;
    }
    
    .password-input:focus ~ .password-strength-indicator {
        display: block;
    }
    
    .strength-weak {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .strength-medium {
        background: #fef3c7;
        color: #92400e;
    }
    
    .strength-strong {
        background: #d1fae5;
        color: #065f46;
    }
    
    .password-error {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #fee2e2;
        padding: 0.625rem 0.875rem;
        border-radius: 8px;
        border-left: 4px solid #dc2626;
    }
    
    .password-tips {
        background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 100%);
        border: 2px solid #64ed88;
        padding: 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    
    .tips-title {
        color: #047857;
        font-weight: 700;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .tips-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .tips-item {
        color: #065f46;
        font-size: 0.875rem;
        padding: 0.375rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .tips-icon {
        color: #64ed88;
        font-weight: bold;
    }
    
    .btn-update-password {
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
    
    .btn-update-password:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(100, 237, 136, 0.5);
        background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
    }
    
    .btn-update-password:active {
        transform: translateY(0);
    }
    
    .password-updated-indicator {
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
    
    .security-badge {
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .dark .password-section {
        background: #1f2937;
        border-color: #374151;
    }
    
    .dark .password-title {
        color: #64ed88;
    }
    
    .dark .password-subtitle {
        color: #9ca3af;
    }
    
    .dark .password-label {
        color: #64ed88;
    }
    
    .dark .password-input {
        background: #111827;
        border-color: #374151;
        color: #f3f4f6;
    }
    
    .dark .password-input:focus {
        background: #1f2937;
    }
</style>

<section class="password-section">
    <header class="password-header">
        <h2 class="password-title">
            <span style="font-size: 2rem;">🔒</span>
            {{ __('Update Password') }}
        </h2>

        <p class="password-subtitle">
            <span>🛡️</span>
            <span>{{ __('Ensure your account is using a long, random password to stay secure.') }}</span>
        </p>
    </header>

    <div class="password-tips">
        <div class="tips-title">
            <span>💡</span>
            <span>Password Security Tips</span>
        </div>
        <ul class="tips-list">
            <li class="tips-item">
                <span class="tips-icon">✓</span>
                <span>Use at least 8 characters</span>
            </li>
            <li class="tips-item">
                <span class="tips-icon">✓</span>
                <span>Include uppercase and lowercase letters</span>
            </li>
            <li class="tips-item">
                <span class="tips-icon">✓</span>
                <span>Add numbers and special characters</span>
            </li>
            <li class="tips-item">
                <span class="tips-icon">✓</span>
                <span>Avoid common words or patterns</span>
            </li>
        </ul>
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="password-form-field">
            <label for="update_password_current_password" class="password-label">
                <span>🔑</span>
                {{ __('Current Password') }}
            </label>
            <div class="password-input-wrapper">
                <input 
                    id="update_password_current_password" 
                    name="current_password" 
                    type="password" 
                    class="password-input" 
                    autocomplete="current-password"
                    placeholder="Enter your current password"
                />
            </div>
            @if($errors->updatePassword->get('current_password'))
                <div class="password-error">
                    <span>⚠️</span>
                    <span>{{ $errors->updatePassword->first('current_password') }}</span>
                </div>
            @endif
        </div>

        <div class="password-form-field">
            <label for="update_password_password" class="password-label">
                <span>🆕</span>
                {{ __('New Password') }}
            </label>
            <div class="password-input-wrapper">
                <input 
                    id="update_password_password" 
                    name="password" 
                    type="password" 
                    class="password-input" 
                    autocomplete="new-password"
                    placeholder="Create a strong password"
                />
                <div class="password-strength-indicator strength-strong">
                    <span>💪 Remember to use a strong, unique password</span>
                </div>
            </div>
            @if($errors->updatePassword->get('password'))
                <div class="password-error">
                    <span>⚠️</span>
                    <span>{{ $errors->updatePassword->first('password') }}</span>
                </div>
            @endif
            <div class="security-badge">
                <span>🔐</span>
                <span>Encrypted & Secure</span>
            </div>
        </div>

        <div class="password-form-field">
            <label for="update_password_password_confirmation" class="password-label">
                <span>✅</span>
                {{ __('Confirm Password') }}
            </label>
            <div class="password-input-wrapper">
                <input 
                    id="update_password_password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    class="password-input" 
                    autocomplete="new-password"
                    placeholder="Confirm your new password"
                />
            </div>
            @if($errors->updatePassword->get('password_confirmation'))
                <div class="password-error">
                    <span>⚠️</span>
                    <span>{{ $errors->updatePassword->first('password_confirmation') }}</span>
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-update-password">
                🔐 {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="password-updated-indicator"
                >
                    <span>✓</span>
                    <span>{{ __('Password Updated Successfully!') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
<style>
    .delete-account-section {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 3px solid #fecaca;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .delete-account-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
    }
    
    .delete-account-section:hover {
        box-shadow: 0 15px 40px rgba(239, 68, 68, 0.2);
        transform: translateY(-5px);
        border-color: #ef4444;
    }
    
    .delete-header {
        border-bottom: 3px solid #ef4444;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .delete-title {
        color: #991b1b;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .delete-subtitle {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.7;
        background: #fef2f2;
        padding: 1.25rem;
        border-radius: 12px;
        border-left: 4px solid #ef4444;
    }
    
    .warning-box {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 2px solid #ef4444;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    
    .warning-title {
        color: #991b1b;
        font-weight: 800;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .warning-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .warning-item {
        color: #7f1d1d;
        font-size: 0.875rem;
        padding: 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
    }
    
    .warning-icon {
        color: #ef4444;
        font-weight: bold;
    }
    
    .btn-delete-account {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 12px rgba(239, 68, 68, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .btn-delete-account:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(239, 68, 68, 0.5);
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    }
    
    .btn-delete-account:active {
        transform: translateY(0);
    }
    
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 50;
        padding: 1rem;
    }
    
    .modal-content {
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        max-width: 32rem;
        width: 100%;
        border: 3px solid #fecaca;
        animation: modalSlideIn 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
    
    .modal-inner {
        padding: 2.5rem;
    }
    
    .modal-title {
        color: #991b1b;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .modal-description {
        color: #6b7280;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        background: #fef2f2;
        padding: 1rem;
        border-radius: 10px;
        border-left: 4px solid #ef4444;
    }
    
    .modal-input-group {
        margin: 1.5rem 0;
    }
    
    .modal-input {
        border: 3px solid #fecaca;
        padding: 0.875rem 1.125rem;
        width: 75%;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #f9fafb;
    }
    
    .modal-input:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        background: white;
    }
    
    .modal-input-error {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px dashed #fecaca;
    }
    
    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
        padding: 0.875rem 2rem;
        border-radius: 10px;
        font-weight: 700;
        border: 2px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #e5e7eb;
        transform: translateY(-2px);
    }
    
    .btn-confirm-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 10px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.4);
    }
    
    .btn-confirm-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(239, 68, 68, 0.5);
    }
    
    .dark .delete-account-section {
        background: #1f2937;
        border-color: #7f1d1d;
    }
    
    .dark .delete-title {
        color: #fca5a5;
    }
    
    .dark .delete-subtitle {
        background: #7f1d1d;
        color: #fecaca;
    }
    
    .dark .modal-content {
        background: #1f2937;
        border-color: #7f1d1d;
    }
    
    .dark .modal-title {
        color: #fca5a5;
    }
    
    .dark .modal-description {
        background: #7f1d1d;
        color: #fecaca;
    }
    
    .dark .modal-input {
        background: #111827;
        border-color: #7f1d1d;
        color: #f3f4f6;
    }
    
    .dark .btn-cancel {
        background: #374151;
        color: #f3f4f6;
        border-color: #4b5563;
    }
</style>

<section class="delete-account-section">
    <header class="delete-header">
        <h2 class="delete-title">
            <span style="font-size: 2rem;">⚠️</span>
            {{ __('Delete Account') }}
        </h2>

        <p class="delete-subtitle">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <div class="warning-box">
        <div class="warning-title">
            <span>🚨</span>
            <span>Warning: This Action Cannot Be Undone</span>
        </div>
        <ul class="warning-list">
            <li class="warning-item">
                <span class="warning-icon">✗</span>
                <span>All your profile information will be permanently deleted</span>
            </li>
            <li class="warning-item">
                <span class="warning-icon">✗</span>
                <span>Your uploaded images and content will be removed</span>
            </li>
            <li class="warning-item">
                <span class="warning-icon">✗</span>
                <span>Your subscription history will be lost</span>
            </li>
            <li class="warning-item">
                <span class="warning-icon">✗</span>
                <span>You will lose access to all premium features</span>
            </li>
        </ul>
    </div>

    <button
        class="btn-delete-account"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <span>🗑️</span>
        <span>{{ __('Delete Account') }}</span>
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="modal-content">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-inner">
                @csrf
                @method('delete')

                <h2 class="modal-title">
                    <span>⚠️</span>
                    <span>{{ __('Are you sure you want to delete your account?') }}</span>
                </h2>

                <p class="modal-description">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>

                <div class="modal-input-group">
                    <label for="password" style="display: block; font-weight: 700; color: #991b1b; margin-bottom: 0.75rem; font-size: 1rem;">
                        🔑 {{ __('Password') }}
                    </label>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="modal-input"
                        placeholder="{{ __('Enter your password to confirm') }}"
                    />

                    @if($errors->userDeletion->get('password'))
                        <div class="modal-input-error">
                            <span>⚠️</span>
                            <span>{{ $errors->userDeletion->first('password') }}</span>
                        </div>
                    @endif
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit" class="btn-confirm-delete">
                        🗑️ {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</section>
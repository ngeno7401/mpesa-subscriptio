<style>
    .subscription-container {
        background: linear-gradient(135deg, #e8f8ee 0%, #f0fdf4 50%, #d1fae5 100%);
        min-height: 100vh;
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    
    .subscription-container::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(100, 237, 136, 0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .subscription-container::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .subscription-header {
        background: linear-gradient(135deg, #64ed88 0%, #4ade80 100%);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3);
        margin-bottom: 2rem;
    }
    
    .subscription-card {
        background: white;
        padding: 3rem;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 3px solid #64ed88;
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .subscription-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(100, 237, 136, 0.25);
    }
    
    .subscription-title {
        color: #047857;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-align: center;
        background: linear-gradient(135deg, #047857 0%, #64ed88 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .price-container {
        text-align: center;
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        padding: 1.5rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        box-shadow: 0 6px 12px rgba(100, 237, 136, 0.3);
    }
    
    .price-amount {
        font-size: 3rem;
        font-weight: 900;
        color: white;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    
    .price-duration {
        font-size: 1.25rem;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
    }
    
    .form-group {
        margin-bottom: 2rem;
    }
    
    .form-label {
        display: block;
        font-weight: 700;
        color: #047857;
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }
    
    .form-input {
        border: 3px solid #d1fae5;
        padding: 1rem 1.25rem;
        width: 100%;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        font-weight: 500;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #64ed88;
        box-shadow: 0 0 0 4px rgba(100, 237, 136, 0.2);
        transform: scale(1.02);
    }
    
    .btn-mpesa {
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        padding: 1.25rem 2.5rem;
        border-radius: 14px;
        font-weight: 800;
        font-size: 1.25rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 16px rgba(100, 237, 136, 0.4);
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-mpesa:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(100, 237, 136, 0.5);
        background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
    }
    
    .btn-mpesa:active {
        transform: translateY(0);
        box-shadow: 0 4px 8px rgba(100, 237, 136, 0.3);
    }
    
    .features-list {
        background: #f0fdf4;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        border-left: 4px solid #64ed88;
    }
    
    .feature-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        color: #065f46;
        font-weight: 600;
    }
    
    .feature-icon {
        background: #64ed88;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.25rem;
        font-weight: bold;
        flex-shrink: 0;
    }
    
    .mpesa-logo {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px dashed #d1fae5;
    }
    
    .secure-badge {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 700;
        margin-top: 1rem;
    }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="subscription-header">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: white; margin: 0; text-align: center;">
                💳 Weekly Subscription
            </h2>
        </div>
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

    </x-slot>

    <div class="subscription-container">
        <div style="max-width: 36rem; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 1;">
            
            @if($activeSubscription)
                <!-- Active Subscription Display -->
                <div class="subscription-card" style="border: 2px solid #10b981;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                        <h2 style="color: #10b981; font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">
                            Active Subscription
                        </h2>
                        <p style="color: #6b7280; font-size: 0.875rem;">
                            You already have an active premium subscription
                        </p>
                    </div>

                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 1.5rem;">
                        <div style="display: grid; gap: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6b7280; font-weight: 500;">📅 Started:</span>
                                <span style="color: #1f2937; font-weight: 600;">{{ $activeSubscription->starts_at->format('M d, Y') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6b7280; font-weight: 500;">⏰ Expires:</span>
                                <span style="color: #1f2937; font-weight: 600;">{{ $activeSubscription->ends_at->format('M d, Y') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #bbf7d0;">
                                <span style="color: #6b7280; font-weight: 500;">⏳ Days Remaining:</span>
                                <span style="color: #10b981; font-weight: 700; font-size: 1.5rem;">
{{ (int) now()->diffInDays($activeSubscription->ends_at) }} days                                </span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6b7280; font-weight: 500;">💰 Amount Paid:</span>
                                <span style="color: #1f2937; font-weight: 600;">KES {{ number_format($activeSubscription->amount, 2) }}</span>
                            </div>
                            @if($activeSubscription->mpesa_receipt)
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6b7280; font-weight: 500;">🧾 Receipt:</span>
                                <span style="color: #1f2937; font-weight: 600; font-family: monospace;">{{ $activeSubscription->mpesa_receipt }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="features-list" style="margin-bottom: 1.5rem;">
                        <div class="feature-item">
                            <div class="feature-icon" style="background: #10b981;">✓</div>
                            <span>Your Profile Is Visible To Clients</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" style="background: #10b981;">✓</div>
                            <span>Upload up to 5 premium images</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" style="background: #10b981;">✓</div>
                            <span>Full profile customization</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" style="background: #10b981;">✓</div>
                            <span>Priority support access</span>
                        </div>
                    </div>

                    <div style="background: #fef3c7; border: 1px solid #fde047; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; text-align: center;">
                        <p style="color: #92400e; font-size: 0.875rem; margin: 0;">
                            ⚠️ You can renew your subscription after it expires on <strong>{{ $activeSubscription->ends_at->format('M d, Y') }}</strong>
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}" style="display: block; width: 100%; background: #3b82f6; color: white; padding: 1rem; border-radius: 0.75rem; text-align: center; font-weight: 600; text-decoration: none; transition: background 0.3s;">
                        🏠 Go to Homepage
                    </a>
                </div>

            @else
                <!-- New Subscription Form -->
                <div class="subscription-card" id="subscription-card">
                    <h2 class="subscription-title">
                        ⭐ Weekly Premium Access
                    </h2>
                    
                    <div class="price-container">
                        <div class="price-amount">KES 5</div>
                        <div class="price-duration">📅 7 Days of Premium</div>
                    </div>

                    <div class="features-list">
                        <div class="feature-item">
                            <div class="feature-icon">✓</div>
                            <span>Your Profile Is Visible To Clients</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✓</div>
                            <span>Upload up to 5 premium images</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✓</div>
                            <span>Full profile customization</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✓</div>
                            <span>Priority support access</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('mpesa.stkpush') }}" id="payment-form">
                        @csrf
                        <div class="form-group">
                            <label for="phone" class="form-label">
                                📱 Enter Your M-Pesa Number
                            </label>
                            <input 
                                type="text" 
                                name="phone" 
                                id="phone" 
                                class="form-input" 
                                placeholder="2547XXXXXXXX"
                                required
                            >
                            <p style="color: #6b7280; font-size: 0.875rem; margin-top: 0.5rem;">
                                Enter your Safaricom number in the format 2547XXXXXXXX
                            </p>
                        </div>
                        
                        <button type="submit" class="btn-mpesa" id="pay-button">
                            🚀 Pay with M-Pesa
                        </button>
                    </form>

                    <div class="mpesa-logo">
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">
                            Powered by M-Pesa STK Push
                        </p>
                        <div style="font-size: 2.5rem; margin: 0.5rem 0;">📱💚</div>
                        <div class="secure-badge">
                            🔒 Secure Payment
                        </div>
                    </div>
                </div>
            @endif

            <!-- Payment Processing Modal -->
            <div id="payment-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center;">
                <div style="background: white; padding: 2rem; border-radius: 1rem; text-align: center; max-width: 400px; margin: 1rem;">
                    <div id="modal-content">
                        <!-- Content will be dynamically updated -->
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem; color: #6b7280;">
                <p style="font-size: 0.875rem;">
                    Your subscription will be activated immediately after payment confirmation
                </p>
            </div>

        </div>
    </div>

    @if(!$activeSubscription)
    <script>
        document.getElementById('payment-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const form = e.target;
            const formData = new FormData(form);
            const payButton = document.getElementById('pay-button');
            const modal = document.getElementById('payment-modal');
            const modalContent = document.getElementById('modal-content');
            
            // Disable button
            payButton.disabled = true;
            payButton.innerHTML = '⏳ Processing...';
            
            try {
                // Initiate STK Push
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.ResponseCode === '0') {
                    // Show modal
                    modal.style.display = 'flex';
                    modalContent.innerHTML = `
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                        <h3 style="color: #1f2937; margin-bottom: 1rem;">Check Your Phone</h3>
                        <p style="color: #6b7280; margin-bottom: 1.5rem;">
                            Enter your M-Pesa PIN to complete the payment
                        </p>
                        <div class="spinner" style="margin: 1.5rem auto;"></div>
                        <p style="color: #9ca3af; font-size: 0.875rem;">
                            Waiting for payment confirmation...
                        </p>
                    `;
                    
                    // Start polling for payment status
                    const checkoutRequestId = data.CheckoutRequestID;
                    checkPaymentStatus(checkoutRequestId);
                } else {
                    throw new Error(data.CustomerMessage || 'Payment request failed');
                }
            } catch (error) {
                alert('Error: ' + error.message);
                payButton.disabled = false;
                payButton.innerHTML = '🚀 Pay with M-Pesa';
            }
        });
        
        async function checkPaymentStatus(checkoutRequestId) {
            const modal = document.getElementById('payment-modal');
            const modalContent = document.getElementById('modal-content');
            let attempts = 0;
            const maxAttempts = 60; // Check for 2 minutes (60 * 2 seconds)
            
            const interval = setInterval(async () => {
                attempts++;
                
                try {
                    const response = await fetch(`/mpesa/status/${checkoutRequestId}`);
                    const data = await response.json();
                    
                    if (data.status === 'completed') {
                        // Payment successful
                        clearInterval(interval);
                        modalContent.innerHTML = `
                            <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                            <h3 style="color: #10b981; margin-bottom: 1rem;">Payment Successful!</h3>
                            <p style="color: #6b7280; margin-bottom: 1.5rem;">
                                Your subscription has been activated
                            </p>
                            <p style="color: #9ca3af; font-size: 0.875rem;">
                                Redirecting to dashboard...
                            </p>
                        `;
                        
                        // Redirect after 2 seconds
                        setTimeout(() => {
                            window.location.href = '/dashboard';
                        }, 2000);
                        
                    } else if (data.status === 'failed') {
                        // Payment failed
                        clearInterval(interval);
                        modalContent.innerHTML = `
                            <div style="font-size: 4rem; margin-bottom: 1rem;">❌</div>
                            <h3 style="color: #ef4444; margin-bottom: 1rem;">Payment Failed</h3>
                            <p style="color: #6b7280; margin-bottom: 1.5rem;">
                                ${data.message || 'Payment was cancelled or failed'}
                            </p>
                            <button onclick="location.reload()" style="background: #3b82f6; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; border: none; cursor: pointer; font-weight: 600;">
                                Try Again
                            </button>
                        `;
                        
                    } else if (attempts >= maxAttempts) {
                        // Timeout
                        clearInterval(interval);
                        modalContent.innerHTML = `
                            <div style="font-size: 4rem; margin-bottom: 1rem;">⏱️</div>
                            <h3 style="color: #f59e0b; margin-bottom: 1rem;">Payment Pending</h3>
                            <p style="color: #6b7280; margin-bottom: 1.5rem;">
                                We're still waiting for payment confirmation. Please check your dashboard in a few minutes.
                            </p>
                            <button onclick="window.location.href='/dashboard'" style="background: #3b82f6; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; border: none; cursor: pointer; font-weight: 600;">
                                Go to Homepage
                            </button>
                        `;
                    }
                } catch (error) {
                    console.error('Error checking payment status:', error);
                }
            }, 2000); // Check every 2 seconds
        }
    </script>
    @endif

    <style>
        .spinner {
            border: 4px solid #f3f4f6;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</x-app-layout>
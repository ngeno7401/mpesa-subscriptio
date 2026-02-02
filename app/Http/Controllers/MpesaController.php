<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Subscription;
use App\Models\PendingPayment;
use Carbon\Carbon;

class MpesaController extends Controller
{
    /**
     * Initiate STK Push
     */
   /**
 * Initiate STK Push
 */
public function stkPush(Request $request)
{
    $request->validate([
        'phone' => 'required|digits:12|starts_with:254',
    ]);

    $user = auth()->user();

    if (!$user) {
        return response()->json(['error' => 'User not authenticated'], 401);
    }

    // Check for active subscription
    $activeSubscription = Subscription::where('user_id', $user->id)
        ->where('status', 'paid')
        ->where('ends_at', '>', now())
        ->latest()
        ->first();

    if ($activeSubscription) {
        return response()->json([
            'error' => 'You already have an active subscription',
            'expires_at' => $activeSubscription->ends_at->format('Y-m-d H:i:s'),
            'days_remaining' => now()->diffInDays($activeSubscription->ends_at)
        ], 400);
    }

    $phone = $request->phone;
    $amount = 5; // KES subscription fee

    $timestamp = now()->format('YmdHis');
    $password = base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);

    // Get Access Token
    $response = Http::withBasicAuth(
        config('mpesa.consumer_key'),
        config('mpesa.consumer_secret')
    )->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

    $accessToken = $response['access_token'] ?? null;

    if (!$accessToken) {
        return response()->json(['error' => 'Failed to get access token'], 500);
    }

    // STK Push
    $stk = Http::withToken($accessToken)->post(
        'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
        [
            'BusinessShortCode' => config('mpesa.shortcode'),
            'Password'          => $password,
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            'Amount'            => $amount,
            'PartyA'            => $phone,
            'PartyB'            => config('mpesa.shortcode'),
            'PhoneNumber'       => $phone,
            'CallBackURL'       => config('mpesa.callback_url'),
            'AccountReference'  => 'Weekly Subscription',
            'TransactionDesc'   => 'KES 5 Weekly Subscription'
        ]
    );

    $response = $stk->json();

    // If STK push was successful, save pending payment
    if (isset($response['CheckoutRequestID'])) {
        PendingPayment::create([
            'user_id' => $user->id,
            'checkout_request_id' => $response['CheckoutRequestID'],
            'phone' => $phone,
            'amount' => $amount,
        ]);

        Log::info('STK Push Initiated & Pending Payment Saved', [
            'user_id' => $user->id,
            'checkout_request_id' => $response['CheckoutRequestID'],
            'phone' => $phone
        ]);
    }

    return $response;
}

    /**
     * Handle M-Pesa callback (CSRF exempt)
     */
    public function callback(Request $request)
    {
        // Log callback for debugging
        Log::info('MPESA CALLBACK RECEIVED', $request->all());

        $stkCallback = data_get($request->all(), 'Body.stkCallback');

        if (!$stkCallback) {
            Log::error('Invalid callback structure');
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback']);
        }

        $checkoutRequestId = $stkCallback['CheckoutRequestID'] ?? null;
        $resultCode = $stkCallback['ResultCode'] ?? null;

        if (!$checkoutRequestId) {
            Log::error('CheckoutRequestID missing in callback');
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Missing CheckoutRequestID']);
        }

        // Find the pending payment
        $pendingPayment = PendingPayment::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$pendingPayment) {
            Log::error('Pending payment not found', ['checkout_request_id' => $checkoutRequestId]);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Payment not found']);
        }

        // Check if transaction was successful
        if ($resultCode != 0) {
            Log::warning('Transaction failed', [
                'checkout_request_id' => $checkoutRequestId,
                'result_code' => $resultCode,
                'result_desc' => $stkCallback['ResultDesc'] ?? 'Unknown error'
            ]);
            
            // Delete pending payment
            $pendingPayment->delete();
            
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Failed transaction logged']);
        }

        // Convert CallbackMetadata into key => value array
        $metadata = collect($stkCallback['CallbackMetadata']['Item'] ?? [])->pluck('Value', 'Name');

        $receiptNumber = $metadata['MpesaReceiptNumber'] ?? null;
        $amount        = $metadata['Amount'] ?? $pendingPayment->amount;
        $phone         = $metadata['PhoneNumber'] ?? $pendingPayment->phone;

        // Get user from pending payment
        $user = $pendingPayment->user;

        if (!$user) {
            Log::error('User not found for pending payment', [
                'pending_payment_id' => $pendingPayment->id,
                'user_id' => $pendingPayment->user_id
            ]);
            $pendingPayment->delete();
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'User not found']);
        }

        // Check if subscription already exists for this receipt
        if ($receiptNumber) {
            $existingByReceipt = Subscription::where('mpesa_receipt', $receiptNumber)->first();
            
            if ($existingByReceipt) {
                Log::info('Subscription already exists for this receipt', ['receipt' => $receiptNumber]);
                $pendingPayment->delete();
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Already Processed']);
            }
        }

        // Create subscription
        $subscription = Subscription::create([
            'user_id'       => $user->id,
            'amount'        => $amount,
            'status'        => 'paid',
            'starts_at'     => now(),
            'ends_at'       => now()->addDays(7),
            'mpesa_receipt' => $receiptNumber,
        ]);

        Log::info('Subscription created successfully', [
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'amount' => $amount,
            'receipt' => $receiptNumber,
            'payment_phone' => $phone
        ]);

        // Make profile visible
        $user->update(['profile_visible' => true]);

        // Delete pending payment (no longer needed)
        $pendingPayment->delete();

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted'
        ]);
    }


    /**
 * Check payment status
 */
public function checkStatus($checkoutRequestId)
{
    // Find pending payment
    $pendingPayment = PendingPayment::where('checkout_request_id', $checkoutRequestId)->first();
    
    if (!$pendingPayment) {
        // Check if subscription was already created
        $user = auth()->user();
        $recentSubscription = Subscription::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->latest()
            ->first();
        
        if ($recentSubscription) {
            return response()->json([
                'status' => 'completed',
                'subscription_id' => $recentSubscription->id
            ]);
        }
        
        return response()->json([
            'status' => 'failed',
            'message' => 'Payment was cancelled or expired'
        ]);
    }
    
    // Payment still pending
    return response()->json([
        'status' => 'pending'
    ]);
}

/**
 * Show subscription page
 */
public function showSubscribe()
{
    $user = auth()->user();
    
    // Check for active subscription
    $activeSubscription = Subscription::where('user_id', $user->id)
        ->where('status', 'paid')
        ->where('ends_at', '>', now())
        ->latest()
        ->first();
    
    return view('subscribe', [
        'activeSubscription' => $activeSubscription
    ]);
}

}
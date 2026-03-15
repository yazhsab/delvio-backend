<?php

namespace App\Traits;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

trait RazorPayUpiTrait
{
    /**
     * Create a Razorpay payment link with UPI as preferred method
     * Works with GPay, PhonePe, Paytm, BHIM, and UPI ID
     */
    public function createRazorpayUpiPaymentLink($order)
    {
        $paymentMethod = $order->payment_method;
        $client = new Api($paymentMethod->public_key, $paymentMethod->secret_key);

        $customerPhone = '+91' . preg_replace('/[^0-9]/', '', $order->user->phone);

        $paymentLink = $client->paymentLink->create([
            'amount' => (int) ($order->total * 100), // Amount in paise
            'currency' => 'INR',
            'accept_partial' => false,
            'description' => 'Order #' . $order->code,
            'customer' => [
                'name' => $order->user->name,
                'email' => $order->user->email ?? '',
                'contact' => $customerPhone,
            ],
            'notify' => [
                'sms' => true,
                'email' => !empty($order->user->email),
            ],
            'reminder_enable' => false,
            'notes' => [
                'order_id' => (string) $order->id,
                'order_code' => $order->code,
            ],
            'callback_url' => route('payment.callback', ['code' => $order->code, 'status' => 'success']),
            'callback_method' => 'get',
        ]);

        // Save payment record
        if ($order->payment == null || $order->payment->status != "pending") {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->session_id = $paymentLink->id;
            $payment->amount = $order->total;
            $payment->save();
        }

        return [
            'payment_link' => $paymentLink->short_url,
            'payment_link_id' => $paymentLink->id,
        ];
    }

    /**
     * Create Razorpay wallet topup via payment link (UPI preferred)
     */
    public function createRazorpayUpiTopupLink($walletTransaction, $paymentMethod)
    {
        $client = new Api($paymentMethod->public_key, $paymentMethod->secret_key);

        $paymentLink = $client->paymentLink->create([
            'amount' => (int) ($walletTransaction->amount * 100),
            'currency' => 'INR',
            'accept_partial' => false,
            'description' => 'Wallet Topup - ' . $walletTransaction->ref,
            'notify' => ['sms' => true, 'email' => false],
            'reminder_enable' => false,
            'notes' => [
                'wallet_transaction_ref' => $walletTransaction->ref,
            ],
            'callback_url' => route('wallet.topup.callback', ['code' => $walletTransaction->ref, 'status' => 'success']),
            'callback_method' => 'get',
        ]);

        $walletTransaction->session_id = $paymentLink->id;
        $walletTransaction->payment_method_id = $paymentMethod->id;
        $walletTransaction->save();

        return [
            'payment_link' => $paymentLink->short_url,
            'payment_link_id' => $paymentLink->id,
        ];
    }

    /**
     * Verify Razorpay payment link status
     */
    public function verifyRazorpayPaymentLink(string $paymentLinkId, $paymentMethod): bool
    {
        $client = new Api($paymentMethod->public_key, $paymentMethod->secret_key);

        try {
            $paymentLink = $client->paymentLink->fetch($paymentLinkId);
            return $paymentLink->status === 'paid';
        } catch (\Exception $e) {
            logger('RazorPay UPI Verify Error: ' . $e->getMessage());
            return false;
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SecurityAuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
    }

    /**
     * Handle Midtrans Payment Notification Callback.
     */
    public function handle(Request $request): JsonResponse
    {
        try {
            $notification = new Notification();
        } catch (Throwable $e) {
            return response()->json(['message' => 'Invalid notification payload: ' . $e->getMessage()], 400);
        }

        $orderNumber = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status ?? 'accept';
        $paymentType = $notification->payment_type ?? 'unknown';

        $order = Order::where('order_number', $orderNumber)->first();
        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Verify SHA512 signature
        $rawSignature = $orderNumber . $notification->status_code . $notification->gross_amount . config('midtrans.server_key');
        $expectedSignature = hash('sha512', $rawSignature);

        if ($notification->signature_key !== $expectedSignature) {
            SecurityAuditLog::record(
                $order->user_id,
                'midtrans_signature_mismatch',
                $request,
                ['order_number' => $orderNumber]
            );
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Handle transaction status
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $order->update(['status' => 'pending']);
            } elseif ($fraudStatus === 'accept') {
                $order->update(['status' => 'confirmed', 'paid_at' => now()]);
            }
        } elseif ($transactionStatus === 'settlement') {
            $order->update(['status' => 'confirmed', 'paid_at' => now()]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
            $order->update(['status' => 'cancelled']);
        } elseif ($transactionStatus === 'pending') {
            $order->update(['status' => 'pending']);
        }

        SecurityAuditLog::record(
            $order->user_id,
            'midtrans_payment_processed',
            $request,
            [
                'order_number' => $orderNumber,
                'status' => $transactionStatus,
                'payment_type' => $paymentType,
            ]
        );

        return response()->json(['message' => 'Payment status updated successfully']);
    }
}

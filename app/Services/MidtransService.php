<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Get or generate Snap Token for an Order.
     */
    public function getSnapToken(Order $order): ?string
    {
        if (! empty($order->snap_token)) {
            return $order->snap_token;
        }

        $order->loadMissing(['items', 'user']);

        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) $item->product_id,
                'price' => (int) round((float) $item->price),
                'quantity' => (int) $item->quantity,
                'name' => mb_substr($item->product_name, 0, 50),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) round((float) $order->total_amount),
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'email' => $order->user?->email ?? 'customer@wikramashop.id',
                'phone' => $order->recipient_phone,
                'shipping_address' => [
                    'address' => $order->shipping_address ?? 'Koperasi SMK Wikrama Bogor',
                ],
            ],
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return $snapToken;
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}

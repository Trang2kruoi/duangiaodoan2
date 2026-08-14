<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function sepayWebhook(Request $request)
    {
        // SePay Webhook format
        // https://docs.sepay.vn/tich-hop-sepay/sepay-webhook
        
        $data = $request->all();
        
        // Log the incoming webhook for debugging
        Log::info('SePay Webhook received:', $data);

        $amountIn = isset($data['transferAmount']) ? $data['transferAmount'] : (isset($data['amountIn']) ? $data['amountIn'] : 0);
        $transactionContent = isset($data['content']) ? $data['content'] : (isset($data['transactionContent']) ? $data['transactionContent'] : '');

        // Extract order ID from content: PROTECH {ID}
        if (preg_match('/PROTECH\s*(\d+)/i', $transactionContent, $matches)) {
            $orderId = $matches[1];
            
            $order = Order::find($orderId);
            if ($order && $order->PaymentStatus !== 'Paid') {
                if ($amountIn >= $order->TotalAmount) {
                    $order->PaymentStatus = 'Paid';
                    $order->save();
                    
                    Log::info("Order {$orderId} payment verified successfully via SePay.");
                } else {
                    Log::warning("Order {$orderId} payment amount mismatch. Expected: {$order->TotalAmount}, Received: {$amountIn}");
                }
            }
        }

        return response()->json(['success' => true]);
    }
}

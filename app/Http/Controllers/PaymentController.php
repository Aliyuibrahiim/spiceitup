<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class PaymentController extends Controller
{
    public function verifyPaystack(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $reference = $request->query('reference');
        if (!$reference) {
            return redirect()->route('shop')->with('error', 'No payment reference provided.');
        }

        $response = \Illuminate\Support\Facades\Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get('https://api.paystack.co/transaction/verify/' . $reference);

        if ($response->successful() && isset($response['data']) && $response['data']['status'] === 'success') {
            $order->update([
                'payment_reference' => $reference,
                'status' => 'processing' // mark as paid
            ]);

            // Clear cart since payment succeeded
            session()->forget('cart');
            
            // Send Order Confirmation Email
            try {
                \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderConfirmationMail($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send order confirmation: " . $e->getMessage());
            }

            return redirect()->route('order.success', $order->id)->with('message', 'Payment successful!');
        }

        return redirect()->route('checkout')->with('error', 'Payment verification failed. Please try again.');
    }
}

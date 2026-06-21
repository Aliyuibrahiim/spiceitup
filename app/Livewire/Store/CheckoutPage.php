<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CheckoutPage extends Component
{
    // Auth State
    public $email = '';
    public $otp = '';
    public $expectedOtp = null;
    public $step = 'auth'; // 'auth', 'otp', 'checkout'

    // Checkout Form
    public $customer_name = '';
    public $customer_phone = '';
    public $shipping_address = '';
    public $shipping_city = '';
    public $shipping_state = '';
    public $notes = '';
    public $payment_method = 'cod';

    // Cart Details
    public $cart = [];
    public $total = 0;

    public function mount()
    {
        $this->cart = session()->get('cart', []);
        
        if (empty($this->cart)) {
            return redirect()->route('shop')->with('error', 'Your cart is empty.');
        }

        $this->calculateTotal();

        if (Auth::check()) {
            $this->step = 'checkout';
            $this->prefillUserData(Auth::user());
        }
    }

    public function calculateTotal()
    {
        $this->total = collect($this->cart)->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function sendOtp()
    {
        $this->validate(['email' => 'required|email']);
        
        // Generate a random 4 digit OTP
        $this->expectedOtp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        
        try {
            \Illuminate\Support\Facades\Mail::to($this->email)->send(new \App\Mail\OtpMail($this->expectedOtp));
        } catch (\Exception $e) {
            $this->addError('email', 'Failed to send verification email. Please check your mail configuration.');
            return;
        }
        
        $this->step = 'otp';
    }

    public function verifyOtp()
    {
        $this->validate(['otp' => 'required|digits:4']);

        if ($this->otp === $this->expectedOtp) {
            // Check if user exists
            $user = User::where('email', $this->email)->first();
            
            if (!$user) {
                // Create user
                $user = User::create([
                    'name' => 'Guest User',
                    'email' => $this->email,
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'customer'
                ]);
            }
            
            Auth::login($user);
            $this->prefillUserData($user);
            $this->step = 'checkout';
        } else {
            $this->addError('otp', 'Invalid OTP. Please try again.');
        }
    }

    public function prefillUserData($user)
    {
        $this->customer_name = $user->name !== 'Guest User' ? $user->name : '';
        $this->customer_phone = $user->phone ?? '';
        $this->shipping_address = $user->address ?? '';
        $this->shipping_city = $user->city ?? '';
        $this->shipping_state = $user->state ?? '';
    }

    public function placeOrder()
    {
        $this->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'payment_method' => 'required|in:cod,paystack'
        ]);

        // Save user profile details if they were empty
        $user = Auth::user();
        if ($user) {
            $user->update([
                'name' => $this->customer_name,
                'phone' => $this->customer_phone,
                'address' => $this->shipping_address,
                'city' => $this->shipping_city,
                'state' => $this->shipping_state,
            ]);
        }

        // Calculate total again to be safe
        $this->calculateTotal();

        $order = Order::create([
            'user_id' => $user->id ?? null,
            'customer_name' => $this->customer_name,
            'customer_email' => $user->email ?? $this->email,
            'customer_phone' => $this->customer_phone,
            'shipping_address' => $this->shipping_address,
            'shipping_city' => $this->shipping_city,
            'shipping_state' => $this->shipping_state,
            'notes' => $this->notes,
            'total_price' => $this->total,
            'status' => 'pending',
            'payment_method' => $this->payment_method,
            'payment_reference' => $this->payment_method === 'paystack' ? 'PENDING_' . Str::random(10) : null
        ]);

        foreach ($this->cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price']
            ]);

            // Optional: Reduce stock
            $product = Product::find($id);
            if ($product && $product->stock_quantity >= $item['quantity']) {
                $product->decrement('stock_quantity', $item['quantity']);
            }
        }

        if ($this->payment_method === 'paystack') {
            // For now, we will just redirect to a mock paystack processing
            // A real integration would redirect to Paystack's payment URL or emit an event to open Paystack inline
            $this->dispatch('init-paystack', orderId: $order->id, email: $order->customer_email, amount: $this->total * 100);
            return;
        }

        // Cash on delivery
        session()->forget('cart');
        
        // Send Order Confirmation Email
        try {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderConfirmationMail($order));
        } catch (\Exception $e) {
            // Log it quietly so it doesn't break checkout if mail fails
            \Illuminate\Support\Facades\Log::error("Failed to send order confirmation: " . $e->getMessage());
        }

        return redirect()->route('order.success', $order->id);
    }

    public function render()
    {
        return view('livewire.store.checkout-page')->layout('components.layouts.store');
    }
}

<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Checkout</h1>
    </div>

    @if (session()->has('error'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50">
            {{ session('error') }}
        </div>
    @endif

    @if ($step === 'auth')
        <div class="bg-white p-6 shadow sm:rounded-lg max-w-md mx-auto">
            <h2 class="text-xl font-semibold mb-4 text-center">Guest Checkout</h2>
            <p class="text-sm text-gray-600 mb-6 text-center">Enter your email to proceed. We'll send a quick verification code.</p>
            
            <form wire:submit.prevent="sendOtp" class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <input type="email" wire:model="email" id="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Send Verification Code
                </button>
            </form>
            <div class="mt-4 text-center text-sm text-gray-500">
                Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500">Log in</a>
            </div>
        </div>

    @elseif ($step === 'otp')
        <div class="bg-white p-6 shadow sm:rounded-lg max-w-md mx-auto">
            <h2 class="text-xl font-semibold mb-4 text-center">Enter Verification Code</h2>
            <p class="text-sm text-gray-600 mb-6 text-center">We've sent a 4-digit code to <strong>{{ $email }}</strong>.<br> <span class="text-xs text-gray-400">(Check your local laravel.log file for the code!)</span></p>
            
            <form wire:submit.prevent="verifyOtp" class="space-y-4">
                <div>
                    <label for="otp" class="block text-sm font-medium text-gray-700 text-center">4-Digit Code</label>
                    <input type="text" wire:model="otp" id="otp" maxlength="4" required class="mt-1 block w-1/2 mx-auto text-center text-2xl tracking-widest rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('otp') <span class="block text-center text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Verify & Continue
                </button>
            </form>
            <div class="mt-4 text-center text-sm">
                <button wire:click="$set('step', 'auth')" class="text-indigo-600 hover:text-indigo-500">Change Email</button>
            </div>
        </div>

    @elseif ($step === 'checkout')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-8 gap-y-10">
            <!-- Shipping Form -->
            <div class="lg:col-span-7">
                <form wire:submit.prevent="placeOrder" id="checkout-form">
                    <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h2>
                        
                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                            <div class="sm:col-span-2">
                                <label for="customer_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" wire:model="customer_name" id="customer_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('customer_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text" wire:model="customer_phone" id="customer_phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('customer_phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2 mt-4">
                                <h2 class="text-lg font-medium text-gray-900 mb-4">Shipping Address</h2>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="shipping_address" class="block text-sm font-medium text-gray-700">Street Address</label>
                                <input type="text" wire:model="shipping_address" id="shipping_address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('shipping_address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                                <input type="text" wire:model="shipping_city" id="shipping_city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('shipping_city') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="shipping_state" class="block text-sm font-medium text-gray-700">State / Province</label>
                                <input type="text" wire:model="shipping_state" id="shipping_state" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('shipping_state') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="notes" class="block text-sm font-medium text-gray-700">Order Notes (Optional)</label>
                                <textarea wire:model="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow sm:rounded-lg p-6">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Payment Method</h2>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input id="payment_cod" wire:model="payment_method" type="radio" value="cod" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                <label for="payment_cod" class="ml-3 block text-sm font-medium text-gray-700">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input id="payment_paystack" wire:model="payment_method" type="radio" value="paystack" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                <label for="payment_paystack" class="ml-3 block text-sm font-medium text-gray-700">
                                    Pay Online (Paystack)
                                </label>
                            </div>
                            @error('payment_method') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-gray-50 rounded-lg shadow px-6 py-6 sm:px-8">
                    <h2 class="text-lg font-medium text-gray-900 mb-6">Order summary</h2>
                    
                    <ul role="list" class="divide-y divide-gray-200">
                        @foreach ($cart as $id => $item)
                            <li class="py-4 flex">
                                <div class="flex-shrink-0 w-16 h-16 border border-gray-200 rounded-md overflow-hidden bg-white">
                                    @if($item['image'])
                                        <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-center object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between text-sm font-medium text-gray-900">
                                            <h3>{{ $item['name'] }}</h3>
                                            <p class="ml-4">₦{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                        </div>
                                    </div>
                                    <div class="flex-1 flex items-end justify-between text-sm">
                                        <p class="text-gray-500">Qty {{ $item['quantity'] }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    
                    <dl class="space-y-6 border-t border-gray-200 pt-6 mt-6 text-sm font-medium text-gray-500">
                        <div class="flex items-center justify-between">
                            <dt>Subtotal</dt>
                            <dd class="text-gray-900">₦{{ number_format($total, 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-200 pt-6">
                            <dt class="text-base text-gray-900">Total</dt>
                            <dd class="text-base text-gray-900">₦{{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8">
                        <button type="submit" form="checkout-form" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-indigo-500 flex justify-center items-center">
                            <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                            <span wire:loading wire:target="placeOrder">Processing...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paystack Script & Event Listener -->
        <script src="https://js.paystack.co/v1/inline.js"></script>
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('init-paystack', (event) => {
                    let orderId = event.orderId;
                    let email = event.email;
                    let amount = event.amount;
                    
                    let handler = PaystackPop.setup({
                        // Fake Test Key for demonstration
                        key: 'pk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 
                        email: email,
                        amount: amount,
                        currency: 'NGN',
                        ref: 'PAYSTACK_' + Math.floor((Math.random() * 1000000000) + 1),
                        callback: function(response) {
                            // On success, redirect to verification route
                            window.location.href = '/paystack/verify/' + orderId + '?reference=' + response.reference;
                        },
                        onClose: function() {
                            alert('Transaction was not completed, window closed.');
                        }
                    });
                    handler.openIframe();
                });
            });
        </script>
    @endif
</div>

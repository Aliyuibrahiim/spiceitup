<div>
    <!-- Backdrop -->
    <div x-show="cartOpen" 
         x-transition.opacity.duration.300ms
         @click="cartOpen = false"
         class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm" style="display: none;"></div>

    <!-- Drawer -->
    <div x-show="cartOpen" 
         x-transition:enter="transform transition ease-in-out duration-300" 
         x-transition:enter-start="translate-x-full" 
         x-transition:enter-end="translate-x-0" 
         x-transition:leave="transform transition ease-in-out duration-300" 
         x-transition:leave-start="translate-x-0" 
         x-transition:leave-end="translate-x-full" 
         class="fixed inset-y-0 right-0 z-50 w-full max-w-md border-l border-border bg-card shadow-2xl flex flex-col" style="display: none;">
         
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-border bg-muted/30">
            <div>
                <h2 class="text-lg font-semibold">Shopping Cart ({{ count($cart) }})</h2>
                @if(count($cart) > 0 && (collect($cart)->first()['product_type'] ?? 'normal') === 'preorder')
                    <span class="inline-flex items-center rounded-full border border-blue-200 px-2.5 py-0.5 text-[10px] font-semibold bg-blue-100 text-blue-800 mt-1">
                        Preorder Cart
                    </span>
                @endif
            </div>
            <button @click="cartOpen = false" class="inline-flex h-8 w-8 items-center justify-center rounded-md hover:bg-muted text-muted-foreground hover:text-foreground transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            @forelse($cart as $id => $item)
                <div class="flex gap-4 p-3 border border-border rounded-lg bg-background">
                    <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="h-20 w-20 rounded-md object-cover border border-border">
                    <div class="flex flex-1 flex-col justify-between">
                        <div class="flex justify-between">
                            <div>
                                <h3 class="font-medium text-sm line-clamp-2">{{ $item['name'] }}</h3>
                                <p class="text-sm text-muted-foreground mt-1">₦{{ number_format($item['price'], 2) }}</p>
                                @if(($item['product_type'] ?? 'normal') === 'preorder')
                                    <span class="inline-block mt-1 text-[10px] font-medium text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">Preorder</span>
                                @endif
                            </div>
                            <button wire:click="removeItem({{ $id }})" class="text-muted-foreground hover:text-destructive h-fit">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center rounded-md border border-border">
                                <button wire:click="updateQuantity({{ $id }}, 'decrease')" class="px-2 py-1 text-muted-foreground hover:bg-muted hover:text-foreground transition-colors" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                <span class="px-2 text-sm font-medium">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $id }}, 'increase')" class="px-2 py-1 text-muted-foreground hover:bg-muted hover:text-foreground transition-colors">+</button>
                            </div>
                            <p class="font-semibold text-sm">₦{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-center space-y-4 text-muted-foreground">
                    <div class="h-16 w-16 rounded-full bg-muted flex items-center justify-center">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-medium text-foreground">Your cart is empty</p>
                        <p class="text-sm mt-1">Looks like you haven't added any spices yet.</p>
                    </div>
                    <button @click="cartOpen = false" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 mt-4">
                        Continue Shopping
                    </button>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if(count($cart) > 0)
            <div class="p-4 border-t border-border bg-muted/20 space-y-4">
                <div class="flex items-center justify-between font-medium">
                    <span>Subtotal</span>
                    <span>₦{{ number_format($this->total, 2) }}</span>
                </div>
                <p class="text-xs text-muted-foreground">Shipping and taxes calculated at checkout.</p>
                <a href="{{ route('checkout') }}" class="flex w-full items-center justify-center rounded-md text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8">
                    Checkout
                </a>
            </div>
        @endif
    </div>
</div>

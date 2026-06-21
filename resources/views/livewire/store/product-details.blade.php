<div class="container mx-auto px-4 py-8 md:py-12">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-muted-foreground mb-8">
        <ol class="flex items-center space-x-2">
            <li>
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            </li>
            <li>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </li>
            <li>
                <a href="{{ route('shop') }}" class="hover:text-primary transition-colors">Shop</a>
            </li>
            <li>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </li>
            <li>
                <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-primary transition-colors">{{ $product->category->name }}</a>
            </li>
            <li>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </li>
            <li class="text-foreground font-medium truncate max-w-[150px] sm:max-w-none">
                {{ $product->name }}
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Product Image -->
        <div class="rounded-2xl overflow-hidden border border-border bg-card aspect-square relative">
            @if($product->image_path)
                <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="object-cover w-full h-full">
            @else
                <div class="w-full h-full flex items-center justify-center text-muted-foreground bg-muted">
                    <svg class="w-24 h-24 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            @endif
            @if($product->stock_quantity < 1)
                <div class="absolute inset-0 bg-background/60 backdrop-blur-sm flex items-center justify-center">
                    <span class="inline-flex items-center rounded-md border border-border px-4 py-2 text-lg font-bold bg-background text-foreground shadow-sm">
                        Out of Stock
                    </span>
                </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="flex flex-col">
            <div class="mb-6">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="inline-flex items-center rounded-full border border-border px-2.5 py-0.5 text-xs font-semibold text-muted-foreground bg-muted/50">
                        {{ $product->category->name }}
                    </span>
                    @if($product->product_type === 'preorder')
                    <span class="inline-flex items-center rounded-full border border-blue-200 px-2.5 py-0.5 text-xs font-semibold bg-blue-100 text-blue-800">
                        Preorder
                    </span>
                    @endif
                    @if($product->shipping_type === 'free_shipping')
                    <span class="inline-flex items-center rounded-full border border-green-200 px-2.5 py-0.5 text-xs font-semibold bg-green-100 text-green-800">
                        Free Shipping
                    </span>
                    @endif
                </div>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">{{ $product->name }}</h1>
                <p class="text-2xl font-semibold text-primary">₦{{ number_format($product->price, 2) }}</p>
                
                @if($product->product_type === 'preorder')
                <div class="mt-4 p-4 rounded-lg bg-blue-50 border border-blue-100 text-blue-900 text-sm">
                    <div class="font-semibold mb-1">Preorder Item</div>
                    <p class="mb-2">This item is currently available for preorder and will ship at a later date.</p>
                    <ul class="list-disc list-inside space-y-1 opacity-90">
                        @if($product->expected_arrival_date)
                        <li>Expected Arrival: <strong>{{ \Carbon\Carbon::parse($product->expected_arrival_date)->format('F j, Y') }}</strong></li>
                        @endif
                        <li>
                            Upfront Payment: 
                            <strong>
                                @if($product->preorder_deposit_type === 'full_price')
                                    Full Price (₦{{ number_format($product->price, 2) }})
                                @elseif($product->preorder_deposit_type === 'percentage')
                                    {{ $product->preorder_deposit_value }}% Deposit (₦{{ number_format($product->price * ($product->preorder_deposit_value / 100), 2) }})
                                @elseif($product->preorder_deposit_type === 'fixed_amount')
                                    ₦{{ number_format($product->preorder_deposit_value, 2) }} Deposit
                                @elseif($product->preorder_deposit_type === 'pay_later')
                                    Pay Later ($0.00 Today)
                                @else
                                    Determined at checkout
                                @endif
                            </strong>
                        </li>
                    </ul>
                </div>
                @endif
            </div>

            <div class="prose prose-sm dark:prose-invert text-muted-foreground mb-8">
                <p>{{ $product->description }}</p>
            </div>

            <div class="space-y-6 pt-6 border-t border-border mt-auto">
                <div>
                    <h3 class="text-sm font-medium mb-3">Availability</h3>
                    @if($product->stock_quantity > 10)
                        <div class="flex items-center text-brand-emerald text-sm font-medium">
                            <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            In Stock ({{ $product->stock_quantity }})
                        </div>
                    @elseif($product->stock_quantity > 0)
                        <div class="flex items-center text-yellow-600 text-sm font-medium">
                            <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Low Stock ({{ $product->stock_quantity }})
                        </div>
                    @else
                        <div class="flex items-center text-destructive text-sm font-medium">
                            <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Out of Stock
                        </div>
                    @endif
                </div>

                <div class="flex items-end gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium">Quantity</label>
                        <div class="flex items-center rounded-md border border-input bg-background h-11 w-32">
                            <button wire:click="decreaseQuantity" class="flex-1 text-muted-foreground hover:bg-muted hover:text-foreground transition-colors h-full rounded-l-md" {{ $product->stock_quantity < 1 || $quantity <= 1 ? 'disabled' : '' }}>-</button>
                            <span class="flex-1 text-center font-medium">{{ $quantity }}</span>
                            <button wire:click="increaseQuantity" class="flex-1 text-muted-foreground hover:bg-muted hover:text-foreground transition-colors h-full rounded-r-md" {{ $product->stock_quantity < 1 || $quantity >= $product->stock_quantity ? 'disabled' : '' }}>+</button>
                        </div>
                    </div>

                    <div class="flex-1">
                        <button wire:click="addToCart" 
                                class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8 w-full"
                                {{ $product->stock_quantity < 1 ? 'disabled' : '' }}>
                            
                            <svg wire:loading.remove wire:target="addToCart" class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            
                            <svg wire:loading wire:target="addToCart" class="mr-2 h-5 w-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>

                            {{ $product->stock_quantity < 1 ? 'Out of Stock' : ($product->product_type === 'preorder' ? 'Preorder Now' : 'Add to Cart') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-24 border-t border-border pt-12">
            <h2 class="text-2xl font-bold tracking-tight mb-8">Related Spices</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="group rounded-xl border border-border bg-card text-card-foreground shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-all">
                        <a href="{{ route('product.details', $related->slug) }}" class="relative aspect-square overflow-hidden bg-muted">
                            @if($related->image_path)
                                <img src="{{ Storage::url($related->image_path) }}" alt="{{ $related->name }}" class="object-cover w-full h-full transition-transform group-hover:scale-105 duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-muted-foreground">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </a>
                        <div class="p-4 flex flex-col flex-1">
                            <a href="{{ route('product.details', $related->slug) }}">
                                <h3 class="font-semibold text-base line-clamp-1 hover:text-primary transition-colors">{{ $related->name }}</h3>
                            </a>
                            <div class="mt-2 pt-2 border-t border-border flex items-center justify-between">
                                <span class="font-bold text-sm">₦{{ number_format($related->price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

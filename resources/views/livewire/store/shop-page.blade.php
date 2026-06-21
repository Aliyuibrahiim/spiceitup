<div class="container mx-auto px-4 py-8 md:py-12">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight">All Spices</h1>
        <p class="text-muted-foreground mt-2">Browse our full collection of premium spices.</p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full md:w-64 shrink-0 space-y-6">
            <!-- Search -->
            <div>
                <h3 class="font-semibold mb-3">Search</h3>
                <div class="relative">
                    <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search spices..." class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-9 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                </div>
            </div>

            <!-- Categories -->
            <div>
                <h3 class="font-semibold mb-3">Categories</h3>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="category" type="radio" value="" id="cat_all" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="cat_all" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">All Categories</label>
                    </div>
                    @foreach($categories as $cat)
                        <div class="flex items-center space-x-2">
                            <input wire:model.live="category" type="radio" value="{{ $cat->slug }}" id="cat_{{ $cat->id }}" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                            <label for="cat_{{ $cat->id }}" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">{{ $cat->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Product Type -->
            <div>
                <h3 class="font-semibold mb-3">Product Type</h3>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="type" type="radio" value="" id="type_all" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="type_all" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">All Types</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="type" type="radio" value="normal" id="type_normal" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="type_normal" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">In Stock Now</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="type" type="radio" value="preorder" id="type_preorder" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="type_preorder" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Preorders</label>
                    </div>
                </div>
            </div>

            <!-- Shipping -->
            <div>
                <h3 class="font-semibold mb-3">Shipping</h3>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="shipping" type="radio" value="" id="ship_all" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="ship_all" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Any Shipping</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input wire:model.live="shipping" type="radio" value="free_shipping" id="ship_free" class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <label for="ship_free" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Free Shipping Only</label>
                    </div>
                </div>
            </div>

            <!-- Sort -->
            <div>
                <h3 class="font-semibold mb-3">Sort By</h3>
                <select wire:model.live="sort" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                    <option value="latest">Latest Arrivals</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                    <option value="name_asc">Name: A to Z</option>
                    <option value="name_desc">Name: Z to A</option>
                </select>
            </div>

            @if($search || $category || $sort !== 'latest' || $type || $shipping)
                <button wire:click="clearFilters" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 px-4 w-full">
                    Clear Filters
                </button>
            @endif
        </div>

        <!-- Product Grid -->
        <div class="flex-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="group rounded-xl border border-border bg-card text-card-foreground shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-all">
                        <a href="{{ route('product.details', $product->slug) }}" class="relative aspect-square overflow-hidden bg-muted">
                            @if($product->image_path)
                                <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="object-cover w-full h-full transition-transform group-hover:scale-105 duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-muted-foreground">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            @if($product->stock_quantity < 1)
                                <div class="absolute inset-0 bg-background/60 flex items-center justify-center">
                                    <span class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold bg-background text-foreground shadow-sm">
                                        Out of Stock
                                    </span>
                                </div>
                            @endif
                            <div class="absolute top-2 right-2 flex flex-col gap-1 items-end">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-background/90 backdrop-blur-sm text-foreground shadow-sm">
                                    {{ $product->category->name }}
                                </span>
                                @if($product->product_type === 'preorder')
                                <span class="inline-flex items-center rounded-full border border-blue-200 px-2.5 py-0.5 text-xs font-semibold bg-blue-100/90 backdrop-blur-sm text-blue-800 shadow-sm">
                                    Preorder
                                </span>
                                @endif
                                @if($product->shipping_type === 'free_shipping')
                                <span class="inline-flex items-center rounded-full border border-green-200 px-2.5 py-0.5 text-xs font-semibold bg-green-100/90 backdrop-blur-sm text-green-800 shadow-sm">
                                    Free Shipping
                                </span>
                                @endif
                            </div>
                        </a>
                        <div class="p-5 flex flex-col flex-1">
                            <a href="{{ route('product.details', $product->slug) }}">
                                <h3 class="font-semibold text-lg line-clamp-1 hover:text-primary transition-colors">{{ $product->name }}</h3>
                            </a>
                            <p class="text-sm text-muted-foreground mt-2 line-clamp-2 flex-1">{{ $product->description }}</p>
                            <div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
                                <span class="font-bold text-lg">₦{{ number_format($product->price, 2) }}</span>
                                <div class="w-32">
                                    <livewire:store.add-to-cart-button :product="$product" :key="$product->id" />
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-muted-foreground">
                        <div class="h-16 w-16 mx-auto rounded-full bg-muted flex items-center justify-center mb-4">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-foreground">No products found</h3>
                        <p class="mt-1">Try adjusting your filters or search query.</p>
                        <button wire:click="clearFilters" class="mt-4 inline-flex items-center justify-center rounded-md text-sm font-medium border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                            Clear all filters
                        </button>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-8 border-t border-border pt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

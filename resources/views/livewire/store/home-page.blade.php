<div class="flex flex-col min-h-screen">
    <!-- Hero Section -->
    <section class="relative w-full overflow-hidden bg-muted/40 border-b border-border">
        <div class="container mx-auto px-4 py-20 md:py-32 flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1 space-y-6 text-center md:text-left z-10">
                <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary/10 text-primary">
                    100% Organic Spices
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">
                    Elevate Your <span class="text-primary">Culinary</span> Journey
                </h1>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto md:mx-0">
                    Discover our collection of premium, handcrafted spices sourced directly from the finest farms around the globe.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-4 justify-center md:justify-start">
                    <a href="{{ route('shop') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8">
                        Shop Now
                    </a>
                    <a href="#featured" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background border border-input hover:bg-accent hover:text-accent-foreground h-11 px-8">
                        View Featured
                    </a>
                </div>
            </div>
            <div class="flex-1 relative z-10 hidden md:block">
                <!-- Abstract spice shapes/design could go here, for now a placeholder illustration -->
                <div class="w-full aspect-square rounded-full bg-gradient-to-tr from-brand-emerald/20 to-primary/40 blur-3xl absolute -z-10"></div>
                <div class="grid grid-cols-2 gap-4 animate-in fade-in zoom-in duration-700">
                    <div class="space-y-4 pt-12">
                        <div class="rounded-2xl bg-card border border-border p-2 shadow-sm overflow-hidden h-48">
                            <div class="w-full h-full bg-muted rounded-xl bg-gradient-to-br from-amber-700 to-amber-900 opacity-80"></div>
                        </div>
                        <div class="rounded-2xl bg-card border border-border p-2 shadow-sm overflow-hidden h-64">
                            <div class="w-full h-full bg-muted rounded-xl bg-gradient-to-br from-red-600 to-red-800 opacity-80"></div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-2xl bg-card border border-border p-2 shadow-sm overflow-hidden h-64">
                            <div class="w-full h-full bg-muted rounded-xl bg-gradient-to-br from-green-700 to-green-900 opacity-80"></div>
                        </div>
                        <div class="rounded-2xl bg-card border border-border p-2 shadow-sm overflow-hidden h-48">
                            <div class="w-full h-full bg-muted rounded-xl bg-gradient-to-br from-yellow-500 to-yellow-700 opacity-80"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    @if($categories->count() > 0)
    <section class="py-16 container mx-auto px-4">
        <h2 class="text-2xl font-bold tracking-tight mb-8">Shop by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group relative overflow-hidden rounded-xl border border-border bg-card p-6 hover:shadow-md transition-all hover:border-primary/50 text-center">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002 2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="font-semibold text-foreground">{{ $category->name }}</h3>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Featured Products Section -->
    <section id="featured" class="py-16 bg-muted/20 border-t border-border">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold tracking-tight">Featured Spices</h2>
                <a href="{{ route('shop') }}" class="text-sm font-medium text-primary hover:underline flex items-center">
                    View all 
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="group rounded-xl border border-border bg-card text-card-foreground shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-all">
                        <a href="{{ route('product.details', $product->slug) }}" class="relative aspect-square overflow-hidden bg-muted">
                            @if($product->image_path)
                                <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="object-cover w-full h-full transition-transform group-hover:scale-105 duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-muted-foreground">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-2 right-2">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-background/90 backdrop-blur-sm text-foreground shadow-sm">
                                    {{ $product->category->name }}
                                </span>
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
                @endforeach
            </div>
        </div>
    </section>
</div>

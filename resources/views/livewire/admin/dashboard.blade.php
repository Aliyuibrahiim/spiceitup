<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-bold tracking-tight">Dashboard</h2>
        <div class="flex items-center gap-2">
            <span class="text-sm text-muted-foreground">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Revenue Card -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Total Revenue</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">₦{{ number_format($totalRevenue, 2) }}</div>
                <p class="text-xs text-muted-foreground mt-1">Lifetime revenue</p>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Total Orders</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">+{{ number_format($totalOrders) }}</div>
                <p class="text-xs text-muted-foreground mt-1">All orders</p>
            </div>
        </div>

        <!-- Products Card -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Products</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ number_format($totalProducts) }}</div>
                <p class="text-xs text-muted-foreground mt-1">Active inventory</p>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Customers</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">+{{ number_format($totalCustomers) }}</div>
                <p class="text-xs text-muted-foreground mt-1">Registered users</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Chart -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7">
        <!-- Placeholder for a Chart in the future -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm col-span-4">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="font-semibold leading-none tracking-tight">Overview</h3>
                <p class="text-sm text-muted-foreground">Store performance this month</p>
            </div>
            <div class="p-6 pt-0 flex items-center justify-center min-h-[300px]">
                <div class="flex flex-col items-center justify-center text-muted-foreground space-y-2">
                    <svg class="h-10 w-10 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="text-sm font-medium opacity-50">Analytics Chart Placeholder</span>
                </div>
            </div>
        </div>
        
        <!-- Recent Sales -->
        <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm col-span-3">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="font-semibold leading-none tracking-tight">Recent Orders</h3>
                <p class="text-sm text-muted-foreground">You made {{ $totalOrders }} sales.</p>
            </div>
            <div class="p-6 pt-0">
                <div class="space-y-8">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center">
                            <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-primary font-medium text-xs uppercase">
                                {{ substr($order->user ? $order->user->name : 'Guest', 0, 2) }}
                            </div>
                            <div class="ml-4 space-y-1">
                                <p class="text-sm font-medium leading-none">{{ $order->user ? $order->user->name : 'Guest Checkout' }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ $order->user ? $order->user->email : 'N/A' }}
                                </p>
                            </div>
                            <div class="ml-auto font-medium">
                                +₦{{ number_format($order->total_price, 2) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted-foreground py-8 text-sm">
                            No orders yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

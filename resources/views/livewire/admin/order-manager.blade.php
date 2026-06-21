<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-3xl font-bold tracking-tight text-foreground">Orders</h1>
            <p class="text-muted-foreground text-sm">View customer orders and update their fulfillment status.</p>
        </div>
        <div class="flex items-center gap-4 flex-wrap">
            <div class="relative">
                <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live="search" type="search" placeholder="Search orders..." class="flex h-10 w-full md:w-64 rounded-md border border-input bg-transparent px-3 py-2 pl-9 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            </div>
            <div class="relative">
                <select wire:model.live="status_filter" class="flex h-10 w-full md:w-48 rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <button wire:click="exportCsv" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-secondary text-secondary-foreground hover:bg-secondary/80 h-10 px-4 py-2 gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Export CSV
            </button>
        </div>
    </div>

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="rounded-lg border border-border bg-card p-4 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-brand-emerald/10 flex items-center justify-center">
                    <svg class="h-4 w-4 text-brand-emerald" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <p class="text-sm font-medium text-foreground">{{ session('message') }}</p>
            </div>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm overflow-hidden">
        <div class="relative w-full overflow-auto">
            <table class="w-full caption-bottom text-sm">
                <thead class="[&_tr]:border-b [&_tr]:border-border bg-muted/50">
                    <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Order ID</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Customer</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Total Amount</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Status</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Date</th>
                        <th class="h-12 px-6 text-right align-middle font-medium text-muted-foreground">Actions</th>
                    </tr>
                </thead>
                <tbody class="[&_tr:last-child]:border-0">
                    @forelse($orders as $order)
                        <tr class="border-b border-border transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-6 align-middle font-medium text-foreground">
                                #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="p-6 align-middle">
                                @if($order->user)
                                    <div class="font-medium text-foreground">{{ $order->user->name }}</div>
                                    <div class="text-xs text-muted-foreground">{{ $order->user->email }}</div>
                                @else
                                    <div class="text-muted-foreground italic">Guest Customer</div>
                                @endif
                            </td>
                            <td class="p-6 align-middle font-medium">
                                ₦{{ number_format($order->total_price, 2) }}
                                <div class="text-xs text-muted-foreground">{{ $order->items->sum('quantity') }} items</div>
                            </td>
                            <td class="p-6 align-middle">
                                @if($order->status === 'delivered')
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-brand-emerald/10 text-brand-emerald">Delivered</div>
                                @elseif($order->status === 'shipped')
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-blue-500/10 text-blue-500">Shipped</div>
                                @elseif($order->status === 'processing')
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-yellow-500/10 text-yellow-600">Processing</div>
                                @elseif($order->status === 'cancelled')
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-destructive/10 text-destructive">Cancelled</div>
                                @else
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-muted text-muted-foreground">Pending</div>
                                @endif
                            </td>
                            <td class="p-6 align-middle text-muted-foreground">
                                {{ $order->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="p-6 align-middle text-right">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="viewOrder({{ $order->id }})" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-secondary hover:text-secondary-foreground h-9 px-3 border border-border">
                                        View Details
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center align-middle text-sm text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <div class="h-12 w-12 rounded-full bg-muted flex items-center justify-center">
                                        <svg class="h-6 w-6 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                    <p>No orders found yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-border bg-muted/20">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- View Order Modal -->
    @if($isModalOpen && $selectedOrder)
        <div class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm flex items-center justify-center animate-in fade-in duration-200">
            <div class="fixed inset-0" wire:click="$set('isModalOpen', false)"></div>
            <div class="relative w-full max-w-2xl bg-card border border-border rounded-xl shadow-lg animate-in zoom-in-95 duration-200 overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="flex items-center justify-between p-6 border-b border-border shrink-0">
                    <div>
                        <h3 class="font-semibold leading-none tracking-tight text-xl">Order #{{ str_pad($selectedOrder->id, 5, '0', STR_PAD_LEFT) }}</h3>
                        <p class="text-sm text-muted-foreground mt-1">{{ $selectedOrder->created_at->format('F d, Y at h:i A') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('orders.download.pdf', $selectedOrder->id) }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium border border-indigo-200 px-3 py-1.5 rounded-md hover:bg-indigo-50 transition-colors">PDF Receipt</a>
                        <a href="{{ route('orders.download.csv', $selectedOrder->id) }}" class="text-sm text-green-600 hover:text-green-800 font-medium border border-green-200 px-3 py-1.5 rounded-md hover:bg-green-50 transition-colors">CSV Export</a>
                        <button wire:click="$set('isModalOpen', false)" class="text-muted-foreground hover:text-foreground ml-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 space-y-6 overflow-y-auto">
                    
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Customer Info -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-semibold uppercase tracking-wider text-muted-foreground">Customer & Shipping</h4>
                            <div class="p-3 bg-muted/50 rounded-lg border border-border space-y-2">
                                <div>
                                    <div class="font-medium text-foreground">{{ $selectedOrder->customer_name }}</div>
                                    <div class="text-sm text-muted-foreground">{{ $selectedOrder->customer_email }} &bull; {{ $selectedOrder->customer_phone }}</div>
                                </div>
                                <div class="pt-2 border-t border-border">
                                    <div class="text-sm text-foreground">{{ $selectedOrder->shipping_address }}</div>
                                    <div class="text-sm text-muted-foreground">{{ $selectedOrder->shipping_city }}, {{ $selectedOrder->shipping_state }}</div>
                                </div>
                                @if($selectedOrder->notes)
                                <div class="pt-2 border-t border-border">
                                    <div class="text-xs font-semibold text-muted-foreground uppercase">Notes:</div>
                                    <div class="text-sm text-foreground">{{ $selectedOrder->notes }}</div>
                                </div>
                                @endif
                                <div class="pt-2 border-t border-border flex items-center justify-between">
                                    <div class="text-xs font-semibold text-muted-foreground uppercase">Payment:</div>
                                    <div class="text-sm font-bold uppercase text-indigo-600">{{ $selectedOrder->payment_method }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Update Status Form -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-semibold uppercase tracking-wider text-muted-foreground">Fulfillment Status</h4>
                            <form wire:submit.prevent="updateStatus" class="flex items-center gap-2">
                                <select wire:model="status" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 whitespace-nowrap">
                                    Update
                                </button>
                            </form>
                            @error('status') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-3">
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-muted-foreground">Order Items</h4>
                        <div class="border border-border rounded-lg overflow-hidden">
                            <table class="w-full text-sm">
                                <thead class="bg-muted/50 border-b border-border">
                                    <tr>
                                        <th class="text-left font-medium p-3 text-muted-foreground">Product</th>
                                        <th class="text-center font-medium p-3 text-muted-foreground">Qty</th>
                                        <th class="text-right font-medium p-3 text-muted-foreground">Unit Price</th>
                                        <th class="text-right font-medium p-3 text-muted-foreground">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedOrder->items as $item)
                                    <tr class="border-b border-border last:border-0 bg-card">
                                        <td class="p-3 font-medium">{{ $item->product ? $item->product->name : 'Deleted Product' }}</td>
                                        <td class="p-3 text-center text-muted-foreground">{{ $item->quantity }}</td>
                                        <td class="p-3 text-right text-muted-foreground">₦{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="p-3 text-right font-medium text-foreground">₦{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-muted/20 border-t border-border">
                                    <tr>
                                        <td colspan="3" class="p-4 text-right font-semibold text-foreground">Total Amount</td>
                                        <td class="p-4 text-right font-bold text-primary text-lg">₦{{ number_format($selectedOrder->total_price, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    @if($selectedOrder->payment_reference)
                    <div class="text-xs text-muted-foreground">
                        <span class="font-medium">Payment Reference:</span> {{ $selectedOrder->payment_reference }}
                    </div>
                    @endif

                </div>
            </div>
        </div>
    @endif
</div>

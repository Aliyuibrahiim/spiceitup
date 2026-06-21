<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">My Orders</h1>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        @if($orders->count() > 0)
            <ul role="list" class="divide-y divide-gray-200">
                @foreach($orders as $order)
                    <li>
                        <div class="block hover:bg-gray-50">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-indigo-600 truncate">
                                        Order #{{ $order->order_number }}
                                    </p>
                                    <div class="ml-2 flex-shrink-0 flex items-center gap-3">
                                        <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800 
                                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </p>
                                        <a href="{{ route('orders.download.pdf', $order->id) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Download PDF</a>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex items-center">
                                        <p class="flex items-center text-sm text-gray-500">
                                            {{ $order->items->count() }} items &bull; ₦{{ number_format($order->total_amount, 2) }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center gap-4 text-sm text-gray-500 sm:mt-0">
                                        <p>
                                            Placed on <time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('M j, Y') }}</time>
                                        </p>
                                        <a href="{{ route('order.success', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium border border-indigo-200 px-2 py-1 rounded">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="p-4 border-t border-gray-200">
                {{ $orders->links() }}
            </div>
        @else
            <div class="px-4 py-12 text-center sm:px-6">
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No orders</h3>
                <p class="mt-1 text-sm text-gray-500">You haven't placed any orders yet.</p>
                <div class="mt-6">
                    <a href="{{ route('shop') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

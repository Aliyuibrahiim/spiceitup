<div class="max-w-3xl mx-auto px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
    <div class="max-w-xl">
        <h1 class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Thank you!</h1>
        <p class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl">It's on the way!</p>
        <p class="mt-2 text-base text-gray-500">Your order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} has placed and will be with you soon.</p>

        <dl class="mt-12 text-sm font-medium">
            <dt class="text-gray-900">Tracking number</dt>
            <dd class="text-indigo-600 mt-2">{{ strtoupper(uniqid('SPICE-')) }}</dd>
        </dl>
    </div>

    <div class="mt-10 border-t border-gray-200">
        <h2 class="sr-only">Your order</h2>

        <h3 class="sr-only">Items</h3>
        @foreach($order->items as $item)
        <div class="py-10 border-b border-gray-200 flex space-x-6">
            <img src="{{ $item->product->image_path ? Storage::url($item->product->image_path) : 'https://placehold.co/400' }}" alt="{{ $item->product->name }}" class="flex-none w-20 h-20 object-center object-cover bg-gray-100 rounded-lg sm:w-40 sm:h-40">
            <div class="flex-auto flex flex-col">
                <div>
                    <h4 class="font-medium text-gray-900">
                        <a href="{{ route('product.details', $item->product->slug) }}">{{ $item->product->name }}</a>
                    </h4>
                </div>
                <div class="mt-6 flex-1 flex items-end">
                    <dl class="flex text-sm divide-x divide-gray-200 space-x-4 sm:space-x-6">
                        <div class="flex">
                            <dt class="font-medium text-gray-900">Quantity</dt>
                            <dd class="ml-2 text-gray-700">{{ $item->quantity }}</dd>
                        </div>
                        <div class="pl-4 flex sm:pl-6">
                            <dt class="font-medium text-gray-900">Price</dt>
                            <dd class="ml-2 text-gray-700">₦{{ number_format($item->unit_price, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
        @endforeach

        <div class="sm:ml-40 sm:pl-6">
            <h3 class="sr-only">Your information</h3>

            <h4 class="sr-only">Addresses</h4>
            <dl class="grid grid-cols-2 gap-x-6 text-sm py-10">
                <div>
                    <dt class="font-medium text-gray-900">Shipping address</dt>
                    <dd class="mt-2 text-gray-700">
                        <address class="not-italic">
                            <span class="block">{{ $order->customer_name }}</span>
                            <span class="block">{{ $order->shipping_address }}</span>
                            <span class="block">{{ $order->shipping_city }}, {{ $order->shipping_state }}</span>
                        </address>
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-900">Payment method</dt>
                    <dd class="mt-2 text-gray-700">
                        <span class="block uppercase">{{ $order->payment_method }}</span>
                    </dd>
                </div>
            </dl>

            <h4 class="sr-only">Summary</h4>
            <dl class="space-y-6 border-t border-gray-200 text-sm pt-10">
                <div class="flex justify-between">
                    <dt class="font-medium text-gray-900">Total</dt>
                    <dd class="text-gray-900">₦{{ number_format($order->total_price, 2) }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>

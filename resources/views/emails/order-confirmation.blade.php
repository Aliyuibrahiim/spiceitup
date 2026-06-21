<x-mail::message>
# Order Confirmation

Thank you for your order from SpiceItUp! 

Your order **#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}** has been received and is currently being processed.

### Order Summary:
@foreach($order->items as $item)
- **{{ $item->product->name }}** (x{{ $item->quantity }}) - ₦{{ number_format($item->unit_price * $item->quantity, 2) }}
@endforeach

<x-mail::panel>
**Total Price:** ₦{{ number_format($order->total_price, 2) }}<br>
**Payment Method:** {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Paystack' }}
</x-mail::panel>

### Shipping Details:
**Name:** {{ $order->shipping_name }}<br>
**Phone:** {{ $order->shipping_phone }}<br>
**Address:** {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }}

<x-mail::button :url="route('order.success', $order->id)">
View Order Status
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

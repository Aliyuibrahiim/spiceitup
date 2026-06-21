<x-mail::message>
# Order Update

Hello {{ $order->shipping_name ?? $order->customer_name }},

Your order **#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}** has been updated!

The current status of your order is now: **{{ strtoupper($order->status) }}**

@if($order->status === 'shipped')
Your spices are on their way! Keep an eye out for your delivery.
@elseif($order->status === 'delivered')
Your order has been delivered. We hope you enjoy your spices!
@elseif($order->status === 'cancelled')
Unfortunately, your order has been cancelled. Please contact support if you have any questions.
@endif

<x-mail::button :url="route('order.success', $order->id)">
View Order Status
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

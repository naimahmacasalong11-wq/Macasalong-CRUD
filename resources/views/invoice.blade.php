<h1>Invoice</h1>

<p>Order #{{ $order->id }}</p>

@foreach($order->items as $item)
    <p>
        {{ $item->product->name }} -
        {{ $item->quantity }} x {{ $item->price }}
        = {{ $item->quantity * $item->price }}
    </p>
@endforeach

<h3>Total: {{ $order->total_amount }}</h3>
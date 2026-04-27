@extends('layouts.app')

@section('content')

<a href="{{ route('orders.index') }}" class="btn btn-secondary mb-3">
    ← Back
</a>

<h3>Order #{{ $order->id }}</h3>

<!-- 💥 EXACT DATABASE TIMESTAMP -->
<p>
    <strong>Date :</strong>
    {{ optional($order->created_at)->format('F d, Y h:i A') }}
</p>

<p><strong>Total:</strong> ₱{{ number_format($order->total_amount, 2) }}</p>
<p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

<hr>

<!-- ORDER ITEMS TABLE -->
<table class="table table-bordered mt-3">

    <thead class="table-dark">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>

        @forelse($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₱{{ number_format($item->price, 2) }}</td>
            <td>₱{{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted">
                No items found
            </td>
        </tr>
        @endforelse

    </tbody>

</table>

<!-- CANCEL ORDER -->
@if($order->status == 'pending')
<form method="POST" action="/orders/{{ $order->id }}/cancel">
    @csrf
    <button class="btn btn-warning">
        Cancel Order
    </button>
</form>
@endif

<!-- DELETE ORDER -->
@if($order->status == 'cancelled')
<form action="{{ route('orders.destroy', $order->id) }}"
      method="POST"
      class="mt-2"
      onsubmit="return confirm('Are you sure you want to delete this order?');">

    @csrf
    @method('DELETE')

    <button class="btn btn-danger">
        Delete Order
    </button>
</form>
@endif

@endsection
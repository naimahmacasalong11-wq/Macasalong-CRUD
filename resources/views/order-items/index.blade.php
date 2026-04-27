@extends('layouts.app')

@section('content')

<style>

/* PAGE FADE IN */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animated-container {
    animation: fadeIn 0.6s ease-in-out;
}

/* ROW HOVER */
.table tbody tr {
    transition: 0.2s ease;
}

.table tbody tr:hover {
    background: #f3e8ff;
    transform: scale(1.01);
}

/* HEADER STYLE */
.custom-header {
    background: linear-gradient(45deg, #6f42c1, #8e44ad);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

</style>

<div class="container animated-container">

    <!-- TITLE -->
    <div class="custom-header">
        <h3 class="mb-0">📦 Order Items</h3>
    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered text-center align-middle">

                    <!-- HEADER -->
                    <thead style="background:#5a2a82; color:white;">
                        <tr>
                            <th>ID</th>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($items as $item)
                        <tr>

                            <td><b>{{ $item->id }}</b></td>

                            <td style="color:#6f42c1;">
                                #{{ $item->order_id }}
                            </td>

                            <td>
                                {{ $item->product->name }}
                            </td>

                            <td>
                                <span class="badge" style="background:#6f42c1;">
                                    {{ $item->quantity }}
                                </span>
                            </td>

                            <td class="text-success fw-bold">
                                ₱{{ number_format($item->price, 2) }}
                            </td>

                            <td class="text-primary fw-bold">
                                ₱{{ number_format($item->subtotal, 2) }}
                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold">Ordering System</h2>
        
    </div>

    {{-- CARDS --}}
    <div class="row g-3">

        {{-- PRODUCTS --}}
        <div class="col-md-4">
            <a href="{{ route('products.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 dashboard-card text-center p-4">

                    <div class="icon">📦</div>
                    <h5 class="mt-2">Products</h5>

                    @if(($productsCount ?? 0) > 0)
                        <h2 class="fw-bold">{{ $productsCount }}</h2>
                    @else
                        <div class="empty">—</div>
                    @endif

                </div>
            </a>
        </div>

        {{-- ORDERS --}}
        <div class="col-md-4">
            <a href="{{ route('orders.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 dashboard-card text-center p-4">

                    <div class="icon">🛒</div>
                    <h5 class="mt-2">Orders</h5>

                    @if(($ordersCount ?? 0) > 0)
                        <h2 class="fw-bold">{{ $ordersCount }}</h2>
                    @else
                        <div class="empty">—</div>
                    @endif

                </div>
            </a>
        </div>

        {{-- ORDER ITEMS --}}
        <div class="col-md-4">
            <a href="{{ route('order-items.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 dashboard-card text-center p-4">

                    <div class="icon">📋</div>
                    <h5 class="mt-2">Order Items</h5>

                    @if(($itemsCount ?? 0) > 0)
                        <h2 class="fw-bold">{{ $itemsCount }}</h2>
                    @else
                        <div class="empty">—</div>
                    @endif

                </div>
            </a>
        </div>

    </div>

</div>

{{-- STYLE --}}
<style>

.dashboard-card {
    border-radius: 15px;
    transition: 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.icon {
    font-size: 30px;
}

.empty {
    font-size: 28px;
    color: #bbb;
    margin-top: 5px;
}

</style>

@endsection
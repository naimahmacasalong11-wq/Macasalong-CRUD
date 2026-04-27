@extends('layouts.app')

@section('content')

<style>
/* CARD FADE IN */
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

.animated-card {
    animation: fadeIn 0.6s ease-in-out;
}

/* TABLE ROW HOVER */
.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background: #f3e8ff;
    transform: scale(1.01);
}

/* BUTTON HOVER */
.btn-animated {
    transition: 0.3s ease;
}

.btn-animated:hover {
    transform: scale(1.05);
    background: #5a2a82 !important;
    color: white !important;
}
</style>

<div class="card shadow border-0 animated-card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:#6f42c1; color:white;">

        <h4 class="mb-0">📦 Products List</h4>

        <a href="{{ route('products.create') }}"
           class="btn btn-light text-dark btn-animated">
            ➕ Add Product
        </a>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle text-center">

            <!-- HEADER -->
            <thead style="background:#2c2c2c; color:white;">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)
                <tr>

                    <td><b>{{ $product->id }}</b></td>

                    <td>{{ $product->name }}</td>

                    <td>₱{{ number_format($product->price, 2) }}</td>

                    <td>
                        <span class="badge" style="background:#6f42c1;">
                            {{ $product->stock }}
                        </span>
                    </td>

                    <td class="text-muted">
                        {{ $product->description }}
                    </td>

                </tr>
                @empty

                <tr>
                    <td colspan="5" class="text-muted">
                        No products found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')

<style>
/* Smooth fade animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animated-card {
    animation: fadeIn 0.6s ease-in-out;
    border: none;
}

/* Button hover effect */
.btn-purple {
    background: #6f42c1;
    color: white;
    transition: 0.3s ease;
}

.btn-purple:hover {
    background: #5a2a82;
    transform: scale(1.03);
}
</style>

<div class="container mt-4">

    <div class="card shadow animated-card">

        <!-- HEADER -->
        <div class="card-header text-white"
             style="background: linear-gradient(45deg, #6f42c1, #8e44ad);">
            <h4 class="mb-0">➕ Add Product</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="fw-bold">Product Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           style="border:2px solid #6f42c1;"
                           required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Price</label>
                    <input type="number" name="price"
                           class="form-control"
                           style="border:2px solid #6f42c1;"
                           required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Stock</label>
                    <input type="number" name="stock"
                           class="form-control"
                           style="border:2px solid #6f42c1;"
                           required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Description</label>
                    <textarea name="description"
                              class="form-control"
                              style="border:2px solid #6f42c1;"></textarea>
                </div>

                <button type="submit"
                        class="btn btn-purple w-100">
                    💾 Save Product
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
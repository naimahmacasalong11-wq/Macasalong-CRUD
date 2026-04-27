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
}

/* VIEW BUTTON HOVER */
.view-btn:hover {
    transform: scale(1.05);
    opacity: 0.9;
}

</style>

<div class="container mt-4 animated-container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 style="color:#6f42c1; font-weight:bold;">
            📦 Orders List
        </h2>

        <a href="{{ route('orders.create') }}"
           class="btn text-white shadow btn-animated"
           style="background:#6f42c1;">
            ➕ Create Order
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover table-bordered text-center">

                <!-- HEADER -->
                <thead style="background:#5a2a82; color:white;">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)
                        <tr>

                            <td><b style="color:#6f42c1;">#{{ $order->id }}</b></td>

                            <td>{{ optional($order->user)->name ?? 'Guest' }}</td>

                            <td>
                                <span class="fw-bold text-success">
                                    ₱{{ number_format($order->total_amount, 2) }}
                                </span>
                            </td>

                            <!-- STATUS -->
                            <td>

                                @if($order->status == 'completed')
                                    <span class="badge px-3 py-2" style="background:#28a745;">
                                        Completed
                                    </span>

                                @elseif($order->status == 'pending')
                                    <span class="badge px-3 py-2" style="background:#ffc107; color:black;">
                                        Pending
                                    </span>

                                @elseif($order->status == 'cancelled')
                                    <span class="badge px-3 py-2" style="background:#dc3545;">
                                        Cancelled
                                    </span>

                                @else
                                    <span class="badge px-3 py-2" style="background:#6c757d;">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif

                            </td>

                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>

                            <!-- VIEW BUTTON -->
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="btn btn-sm text-white view-btn"
                                   style="background:#0d6efd;">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-muted">
                                No orders found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
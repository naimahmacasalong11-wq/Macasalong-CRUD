<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ordering System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

/* FULL PAGE BACKGROUND */
body {
    background: linear-gradient(135deg, #f3e8ff, #ffffff);
}

/* FADE ANIMATION */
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

.page-content {
    animation: fadeIn 0.6s ease-in-out;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    min-height: 100vh;
    background: linear-gradient(180deg, #6f42c1, #8e44ad);
    padding: 20px;
    box-shadow: 5px 0 15px rgba(0,0,0,0.15);
}

/* SIDEBAR TITLE */
.sidebar h4 {
    color: white;
    font-weight: bold;
}

/* SIDEBAR BUTTONS */
.sidebar a {
    transition: 0.3s ease;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.2);
}

.sidebar a:hover {
    background: white !important;
    color: #6f42c1 !important;
    transform: translateX(5px);
}

/* BACK BUTTON */
.back-btn {
    transition: 0.3s ease;
    border-radius: 8px;
}

.back-btn:hover {
    transform: scale(1.05);
    background: #6f42c1 !important;
    color: white !important;
}

/* CONTENT AREA */
.content-area {
    background: rgba(255,255,255,0.8);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

    </style>

</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h4 class="text-center mb-4">
            🧾 Ordering System
        </h4>

        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-light w-100 mb-2">
            📊 Dashboard
        </a>

        <a href="{{ route('orders.index') }}"
           class="btn btn-outline-light w-100 mb-2">
            🧾 Orders
        </a>

        <a href="{{ route('products.index') }}"
           class="btn btn-outline-light w-100 mb-2">
            📦 Products
        </a>

        <a href="{{ route('order-items.index') }}"
           class="btn btn-outline-light w-100 mb-2">
            📑 Order Items
        </a>

    </div>

    <!-- CONTENT -->
    <div class="p-4 w-100 page-content">

        <div class="content-area">

            {{-- BACK BUTTON --}}
            @if(!request()->routeIs('dashboard'))
                <a href="javascript:history.back()"
                   class="btn btn-light mb-3 back-btn">
                    ← Back
                </a>
            @endif

            {{-- SUCCESS --}}
            @if(session('success'))
                <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if(session('error'))
                <div class="alert alert-danger shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDATION --}}
            @if($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PAGE CONTENT --}}
            @yield('content')

        </div>

    </div>

</div>

</body>
</html>
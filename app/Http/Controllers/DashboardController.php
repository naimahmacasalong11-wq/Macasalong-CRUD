<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'productsCount' => Product::count(),
            'ordersCount' => Order::count(),
            'itemsCount' => OrderItem::count(),
        ]);
    }
}
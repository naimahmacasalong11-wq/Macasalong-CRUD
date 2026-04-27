<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;

class OrderItemController extends Controller
{
    public function index()
    {
        $items = OrderItem::with(['order', 'product'])->get();
        return view('order-items.index', compact('items'));
    }
}
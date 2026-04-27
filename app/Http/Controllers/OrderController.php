<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::all();
        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1'
        ]);

        DB::beginTransaction();

        try {

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => 0,
                'status' => 'pending'
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $product = Product::find($item['product_id']);

                if (!$product) {
                    DB::rollBack();
                    return back()->with('error', 'Product not found');
                }

                if ($item['quantity'] > $product->stock) {
                    DB::rollBack();
                    return back()->with('error',
                        'Not enough stock for ' . $product->name .
                        '. Available: ' . $product->stock
                    );
                }

                $price = $product->price;
                $subtotal = $price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal
                ]);

                $product->stock -= $item['quantity'];
                $product->save();

                $total += $subtotal;
            }

            $order->update([
                'total_amount' => $total
            ]);

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong');
        }
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order cannot be cancelled');
        }

        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);

            if ($product) {
                $product->stock += $item->quantity;
                $product->save();
            }
        }

        $order->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Order cancelled successfully');
    }

    // ✅ NEW: DELETE ORDER (ONLY FOR CANCELLED)
    public function destroy(Order $order)
    {
        if ($order->status !== 'cancelled') {
            return back()->with('error', 'Only cancelled orders can be deleted');
        }

        $order->items()->delete(); // delete items first
        $order->delete();          // delete order

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully');
    }
}
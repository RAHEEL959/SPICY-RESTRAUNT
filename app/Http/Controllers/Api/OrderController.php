<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller {
    public function store(Request $request) {
        $deliveryFee = ($request->order_type === 'takeaway') ? 0 : 20.00; // $20 GST/Fee
        
        $order = Order::create([
            'user_id' => auth()->id(),
            'branch_id' => $request->branch_id,
            'order_type' => $request->order_type,
            'subtotal' => $request->subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $request->subtotal + $deliveryFee,
            'status' => 'pending',
            'order_number' => 'F' . strtoupper(uniqid()),
            'pickup_code' => ($request->order_type === 'takeaway') ? rand(1000, 9999) : null,
        ]);

        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        return response()->json(['message' => 'Order placed successfully', 'order' => $order]);
    }

    public function trackOrder($id) {
        $order = Order::with('items.product')->where('user_id', auth()->id())->findOrFail($id);
        return response()->json(['order' => $order]);
    }
}

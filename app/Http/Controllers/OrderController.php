<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
     $validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'nullable|email',
    'address' => 'required_if:method,delivery|nullable|string|max:500',
    'phone' => 'required|numeric',
    'method' => 'required|in:takeaway,delivery',
    'payment_method' => 'required|in:Card,Cash on Delivery',
    'items' => 'required|array|min:1',
    'items.*.id' => 'required|integer',
    'items.*.name' => 'required|string',
    'items.*.quantity' => 'required|integer|min:1',
    'items.*.price' => 'required|numeric|min:0',
    'items.*.size' => 'nullable|string',
]);
        // Calculate total
        $total = collect($validated['items'])->sum(fn($item) => $item['price'] * $item['quantity']);

        // Create order
   $order = Order::create([
    'name' => $validated['name'],
    'email' => $validated['email'] ?? null,
    'address' => $validated['address'] ?? null,
    'phone' => $validated['phone'],
    'method' => $validated['method'],
    'payment_method' => $validated['payment_method'],
    'total' => $total,
    'status' => 'pending',
]);

        // Save items
        foreach ($validated['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'size' => $item['size'] ?? null,
                'price' => $item['price'],
            ]);
        }

        return response()->json([
            'message' => 'Order placed successfully!',
            'order_id' => $order->id
        ]);
    }
}

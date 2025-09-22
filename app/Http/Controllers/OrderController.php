<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;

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
            'items.*.id' => 'nullable|integer',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.size' => 'nullable|string',
        ]);

        $total = collect($validated['items'])->sum(fn($item) => $item['price'] * $item['quantity']);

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

        foreach ($validated['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'] ?? null,
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'size' => $item['size'] ?? null,
                'price' => $item['price'],
            ]);
        }

        // Notify all admins (database + broadcast)
        $admins = User::role(['admin', 'super admin'])->get();
        Notification::send($admins, new NewOrderNotification($order));

        return response()->json([
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
        ]);
    }
}

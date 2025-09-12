<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'method' => 'required|string',
            'payment_method' => 'required|string',
            'total' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer',
            'items.*.price' => 'required|numeric',
        ]);

        try {
            $order = Order::create($request->only('name','email','phone','address','method','payment_method','total'));

            foreach ($request->items as $item) {
                $order->items()->create($item);
            }

            $admins = User::role('admin')->get();
            Notification::send($admins, new NewOrderNotification($order));

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

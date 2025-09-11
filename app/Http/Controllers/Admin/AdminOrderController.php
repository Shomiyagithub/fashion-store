<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index() {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();
        return response()->json($orders);
    }

    public function show($id) {
        $order = Order::with('items')->findOrFail($id);
        return response()->json($order);
    }

    public function updateStatus(Request $request, $id) {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['status' => 'success', 'order' => $order]);
    }

    public function destroy($id) {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(['status' => 'deleted']);
    }
}

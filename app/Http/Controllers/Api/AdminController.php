<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'package', 'payment')->latest()->get();
        return response()->json($orders);
    }

    public function verifyPayment(Request $request, Order $order)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        if (!$order->payment) {
            return response()->json(['message' => 'No payment proof found'], 404);
        }

        if ($request->action === 'approve') {
            $order->payment->update(['status' => 'Diterima']);
            $order->update(['status' => 'Diproses']);
            return response()->json(['message' => 'Payment approved, order is now processing']);
        } else {
            $order->payment->update(['status' => 'Ditolak']);
            $order->update(['status' => 'Menunggu Pembayaran']);
            return response()->json(['message' => 'Payment rejected']);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:Menunggu Pembayaran,Menunggu Verifikasi,Diproses,Selesai,Dibatalkan',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json(['message' => 'Order status updated successfully', 'order' => $order]);
    }
}

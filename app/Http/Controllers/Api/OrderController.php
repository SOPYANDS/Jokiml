<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('package', 'payment')->latest()->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'ml_id' => 'required|string',
            'server_id' => 'required|string',
            'nickname' => 'required|string',
            'note' => 'nullable|string',
        ]);

        $package = Package::findOrFail($request->package_id);

        $order = $request->user()->orders()->create([
            'package_id' => $package->id,
            'ml_id' => $request->ml_id,
            'server_id' => $request->server_id,
            'nickname' => $request->nickname,
            'note' => $request->note,
            'total' => $package->price,
            'status' => 'Menunggu Pembayaran',
        ]);

        return response()->json(['message' => 'Order created successfully', 'order' => $order], 201);
    }

    public function show(Request $request, Order $order)
    {
        if ($request->user()->id !== $order->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $order->load('package', 'payment');
        return response()->json($order);
    }

    public function payment(Request $request, Order $order)
    {
        if ($request->user()->id !== $order->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'proof' => 'required|image|max:2048', // max 2MB
        ]);

        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('payments', 'public');

            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                ['proof' => $path, 'status' => 'Menunggu Verifikasi']
            );

            $order->update(['status' => 'Menunggu Verifikasi']);

            return response()->json(['message' => 'Payment proof uploaded successfully', 'payment' => $payment]);
        }

        return response()->json(['message' => 'Failed to upload proof'], 400);
    }
}

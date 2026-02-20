<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->select(['id', 'order_no', 'style', 'customer', 'qty_order', 'due_date'])
            ->orderBy('order_no')
            ->get();
        return view('orders.index', compact('orders'));
    }

    public function store(StoreOrderRequest $request)
    {
        Order::create($request->validated());
        return back()->with('ok', 'Order berhasil ditambahkan');
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        try {
            $order->update($request->validated());
            return response()->json(['message' => 'Order berhasil diupdate'], 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => $e->getMessage() ?: 'Gagal update order.',
            ], 422);
        }
    }

    public function destroy(Order $order): JsonResponse
    {
        try {
            $order->delete();
            return response()->json(['message' => 'Order berhasil dihapus'], 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => $e->getMessage() ?: 'Gagal hapus order.',
            ], 422);
        }
    }
}
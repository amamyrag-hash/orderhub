<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Services\PlaceOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return Order::visibleTo($request->user())
            ->with('items.product')
            ->latest()
            ->paginate(10);
    }

    public function create()
    {
        //
    }

    public function store(StoreOrderRequest $request, PlaceOrderService $service)
    {
        $order = $service->handle($request->user(), $request->validated('items'));

        return response()->json($order, 201);
    }

    public function show(Order $order)
    {
        return $order->load('items.product');
    }

    public function edit(string $id)
    {
        //
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {
            $order->update($request->validated());
        });
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\ProductNotFoundException;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
<<<<<<< HEAD
=======
use App\Services\PlaceOrderService;
use Illuminate\Http\Request;
>>>>>>> database
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
<<<<<<< HEAD
        $order = Order::orderBy('id', 'desc')->paginate(10);
=======
        return Order::visibleTo($request->user())
            ->with('items.product')
            ->latest()
            ->paginate(10);
>>>>>>> database
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
<<<<<<< HEAD
    public function store(StoreOrderRequest $request)
    {
        //
=======
    public function store(StoreOrderRequest $request, PlaceOrderService $service)
    {
        try {
            $order = $service->handle($request->user(), $request->validated('items'));

            return response()->json([$order, 201]);

        } catch (InsufficientStockException|ProductNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ]);
        }

>>>>>>> database
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return $order->load('items.product');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {
            $order->update($request->validated());
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}

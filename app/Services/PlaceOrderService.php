<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\ProductNotFoundException;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PlaceOrderService
{
    public function handle(Customer $customer, array $items): Order
    {
        $items = $this->mergeItems($items);

        return DB::transaction(function () use ($customer, $items) {
            $products = Product::query()
                ->whereIn('id', array_keys($items))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product) {
                    throw new ProductNotFoundException($productId);
                }

                if ($product->stock < $quantity) {
                    throw new InsufficientStockException($product, $quantity);
                }
            }

            $order = Order::create([
                'customer_id' => $customer->id,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $total = 0;

            foreach ($items as $productId => $quantity) {
                $product = $products->get($productId);
                $unitprice = $product->price;

                $order->items()->create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitprice,
                ]);

                $total += $unitprice * $quantity;
                $product->decrement('stock', $quantity);
            }

            $order->update(['unit_price' => $total]);

            return $order;
        });

    }

    private function mergeItems(array $items): array
    {
        $merge = [];
        foreach ($items as $item) {
            $id = (int) $item['product_id'];
            $merge[$id] = ($merge[$id] ?? 0) + ($item['quantity']);
        }

        return $merge;
    }
}

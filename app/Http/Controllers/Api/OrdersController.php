<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['user', 'items', 'billingAddress', 'shippingAddress',
          ])
            ->latest()
            ->paginate();

        return OrderResource::collection($orders);
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        $order->load(['user', 'items', 'billingAddress','shippingAddress',
        ]);

        return new OrderResource($order);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'payment_method' => 'required|in:stripe',
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($validated, $user) {
            $cartItems = Cart::with('product')
                ->where('user_id', $user->id)
                ->whereHas('product', function ($query) use ($validated) {
                    $query->where('store_id', $validated['store_id'])
                        ->where('status', 'active');
                })
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                return null;
            }

            $total = 0;
            $items = [];

            foreach ($cartItems as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)
                    ->where('store_id', $validated['store_id'])
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    $cartItem->quantity < 1 ||
                    $product->quantity < $cartItem->quantity
                ) {
                    abort(422, 'A product is unavailable or has insufficient stock.');
                }

                $total += $product->price * $cartItem->quantity;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $cartItem->quantity,
                ];
            }

            $order = Order::create([
                'store_id' => $validated['store_id'],
                'user_id' => $user->id,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'payment_status' => 'pending',
                'total' => $total,
                'shipping' => 0,
                'tax' => 0,
                'discount' => 0,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            Cart::where('user_id', $user->id)
                ->whereIn('product_id', collect($items)->pluck('product_id'))
                ->delete();

            return $order;
        });

        if (!$order) {
            return response()->json([
                'message' => 'No available cart items for this store.',
            ], 422);
        }

        return response()->json(
            new OrderResource($order->load(['items', 'billingAddress', 'shippingAddress',])),
            201
        );
    }

    public function update(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Order status can only be changed by authorized server-side workflows.',
        ], 403);
    }

    public function destroy(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->whereKey($id)
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'No order with this ID.',
            ], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'Paid orders cannot be deleted.',
            ], 422);
        }

        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully.',
        ]);
    }
}

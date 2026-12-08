<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\CartResource;
use App\Models\Cart;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with('product')->paginate();

        return CartResource::collection($cart);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('product_id', $validated['product_id'])
            ->first();

        if ($cart) {
            $cart->quantity += $validated['quantity'];
            $cart->save();
        } else {
            $cart = Cart::create($validated);
        }

        return response()->json(
            new CartResource($cart->load('product')),
            200
        );
    }

    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update($validated);

        return response()->json(
            new CartResource($cart->load('product')),
            200
        );
    }

    public function destroy($id)
    {
        $result = Cart::destroy($id);

        if ($result === 0) {
            return response()->json([
                'message' => 'No cart item with this ID',
            ], 404);
        }

        return response()->json([
            'message' => 'Cart item deleted successfully',
        ]);
    }

    public function clear()
    {
        Cart::query()->delete();

        return response()->json([
            'message' => 'Cart cleared successfully',
        ]);
    }
}

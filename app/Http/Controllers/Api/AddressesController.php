<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Models\Order;
use App\Models\OrderAdress;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressesController extends Controller
{
    public function index(Order $order)
    {
        $addresses = $order->addresses;

        return AddressResource::collection($addresses);
    }

    public function show(Order $order, OrderAdress $address)
    {
        if ($address->order_id !== $order->id) {
            return response()->json([
                'message' => 'Address not found for this order',
            ], 404);
        }

        return new AddressResource($address);
    }

    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(['billing', 'shipping']),
            ],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'required|string|max:255',
            'street_address' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'required|string|size:2',
        ]);

        $address = $order->addresses()
            ->where('type', $validated['type'])
            ->first();

        if ($address) {
            $address->update($validated);
        } else {
            $address = $order->addresses()->create($validated);
        }

        return response()->json(
            new AddressResource($address),
            200
        );
    }

    public function update(
        Request $request,
        Order $order,
        OrderAdress $address
    ) {
        if ($address->order_id !== $order->id) {
            return response()->json([
                'message' => 'Address not found for this order',
            ], 404);
        }

        $validated = $request->validate([
            'type' => [
                'sometimes',
                'required',
                Rule::in(['billing', 'shipping']),
            ],
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|nullable|email|max:255',
            'phone_number' => 'sometimes|required|string|max:255',
            'street_address' => 'sometimes|nullable|string|max:255',
            'city' => 'sometimes|required|string|max:255',
            'postal_code' => 'sometimes|nullable|string|max:255',
            'state' => 'sometimes|nullable|string|max:255',
            'country' => 'sometimes|required|string|size:2',
        ]);

        $address->update($validated);

        return response()->json(
            new AddressResource($address),
            200
        );
    }

    public function destroy(Order $order, OrderAdress $address)
    {
        if ($address->order_id !== $order->id) {
            return response()->json([
                'message' => 'Address not found for this order',
            ], 404);
        }

        $address->delete();

        return response()->json([
            'message' => 'Address deleted successfully',
        ], 200);
    }
}

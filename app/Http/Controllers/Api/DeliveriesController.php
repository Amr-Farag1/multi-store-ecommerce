<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveriesController extends Controller
{
    public function show($id)
    {
        return Delivery::query()
            ->select([
                'id',
                'order_id',
                'status',
            ])
            ->where('id', $id)
            ->firstOrFail();
    }

    public function update(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:pending,assigned,picked_up,in_transit,delivered,cancelled',
            ],
        ]);

        $delivery->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Delivery status updated successfully.',
            'delivery' => [
                'id' => $delivery->id,
                'order_id' => $delivery->order_id,
                'driver_id' => $delivery->driver_id,
                'status' => $delivery->status,
            ],
        ]);
    }
}

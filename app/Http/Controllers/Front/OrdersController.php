<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrdersController extends Controller
{
    public function show(Order $order)
    {
        $delivery = $order->delivery()
            ->select([
                'id',
                'order_id',
                'status',
            ])
            ->first();

        return view('front.orders.show', [
            'order' => $order,
            'delivery' => $delivery,
        ]);
    }
}

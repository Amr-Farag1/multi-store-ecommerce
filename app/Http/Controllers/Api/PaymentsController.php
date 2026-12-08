<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Http\Resources\PaymentsResource;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class PaymentsController extends Controller
{
    public function store(Request $request, Order $order)
    {
        if (!$request->user() || $order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'This order has already been paid.',
            ], 422);
        }

        if (!$order->items()->exists()) {
            return response()->json([
                'message' => 'Cannot pay for an empty order.',
            ], 422);
        }

        $amount = (int) round($order->total * 100);

        if ($amount < 50) {
            return response()->json([
                'message' => 'Order total must be at least $0.50.',
            ], 422);
        }

        $stripe = new StripeClient(
            config('services.stripe.secret_key')
        );

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Order #' . $order->id,
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => 1,
                ],
            ],

            // Use the existing Front success and cancel routes.
            'success_url' => route('stripe.success', [
                'order' => $order->id,
            ]) . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route('stripe.cancel', [
                'order' => $order->id,
            ]),

            'client_reference_id' => (string) $order->id,

            'metadata' => [
                'order_id' => (string) $order->id,
            ],

            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => (string) $order->id,
                ],
            ],
        ]);

        return response()->json([
            'message' => 'Checkout session created.',
            'order_id' => $order->id,
            'session_id' => $session->id,
            'checkout_url' => $session->url,
        ], 201);
    }

    public function index(Request $request, Order $order)
    {
        if (!$request->user() || $order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        $payments = Payment::where('order_id', $order->id)
            ->latest()
            ->get();

        return PaymentsResource::collection($payments);
    }

    public function show(Request $request, Order $order, Payment $payment)
    {
        if (
            !$request->user() ||
            $order->user_id !== $request->user()->id ||
            $payment->order_id !== $order->id
        ) {
            return response()->json([
                'message' => 'Payment not found.',
            ], 404);
        }

        return new PaymentsResource($payment);
    }
}

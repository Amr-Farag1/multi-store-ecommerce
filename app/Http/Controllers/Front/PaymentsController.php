<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class PaymentsController extends Controller
{
    public function create(Order $order)
    {
        return view('front.payments.create', [
            'order' => $order,
        ]);
    }


    public function createCheckoutSession(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'This order has already been paid.',
            ], 422);
        }

        $amount = (int) round($order->total * 100);

        if ($amount < 50) {
            return response()->json([
                'message' => 'Order total must be at least $0.50.',
            ], 422);
        }

        $stripe = new \Stripe\StripeClient(
            config('services.stripe.secret_key')
        );

        $session = $stripe->checkout->sessions->create([
            'ui_mode' => 'embedded_page',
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

            'return_url' => route('stripe.success', [
                'order' => $order->id,
            ]) . '?session_id={CHECKOUT_SESSION_ID}',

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
            'clientSecret' => $session->client_secret,
        ]);
    }




    public function success(Request $request, Order $order)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            abort(400, 'Missing Stripe session ID.');
        }

        try {
            $stripe = new StripeClient(
                config('services.stripe.secret_key')
            );

            $session = $stripe->checkout->sessions->retrieve(
                $sessionId
            );

            if (
                ($session->metadata->order_id ?? null) !== (string) $order->id ||
                $session->client_reference_id !== (string) $order->id
            ) {
                abort(403, 'Payment session does not match this order.');
            }

            $expectedAmount = (int) round($order->total * 100);

            if (
                $session->currency !== 'usd' ||
                $session->amount_total !== $expectedAmount
            ) {
                abort(400, 'Payment amount or currency mismatch.');
            }

            // صفحة النجاح لا تغيّر حالة الطلب؛ الـ Webhook هو المسؤول عن ذلك.
            return view('front.payments.success', [
                'order' => $order->fresh(),
                'paymentConfirmed' => $session->payment_status === 'paid'
                    && $order->fresh()->payment_status === 'paid',
            ]);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            report($e);

            return response(
                'Unable to verify payment with Stripe. Please try again.',
                502
            );
        }
    }



    public function cancel(Order $order)
    {
        return redirect()
            ->route('orders.payments.create', $order)
            ->with('error', 'Payment was cancelled.');
    }
}

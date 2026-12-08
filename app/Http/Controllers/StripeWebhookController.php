<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StripeWebhookEvent;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        if (!$secret || !$signature) {
            return response('Missing webhook configuration.', 400);
        }

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $secret
            );
        } catch (UnexpectedValueException $e) {
            Log::warning('Stripe webhook: invalid payload');

            return response('Invalid payload.', 400);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook: invalid signature');

            return response('Invalid signature.', 400);
        }

        if ($event->type !== 'checkout.session.completed') {
            return response('Event received.', 200);
        }

        $session = $event->data->object;

        if (
            $session->mode !== 'payment' ||
            $session->payment_status !== 'paid'
        ) {
            return response('Payment not completed.', 200);
        }

        $orderId = $session->metadata->order_id ?? null;

        if (!$orderId) {
            Log::warning('Stripe webhook: missing order_id', [
                'event_id' => $event->id,
                'session_id' => $session->id,
            ]);

            return response('Missing order reference.', 400);
        }

        try {
            $result = DB::transaction(function () use (
                $event,
                $session,
                $orderId
            ) {
                $order = Order::whereKey($orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return 'order_not_found';
                }

                $expectedAmount = (int) round($order->total * 100);

                if (
                    $session->currency !== 'usd' ||
                    $session->amount_total !== $expectedAmount ||
                    $session->client_reference_id !== (string) $order->id
                ) {
                    return 'order_mismatch';
                }

                // Prevent processing the same Stripe event twice.
                if (
                    StripeWebhookEvent::where('event_id', $event->id)->exists()
                ) {
                    return 'duplicate_event';
                }

                // Prevent stock deduction for an already-paid order.
                if (
                    $order->payment_status === 'paid' ||
                    Payment::where('order_id', $order->id)
                    ->where('transaction_id', $session->id)
                    ->exists()
                ) {
                    return 'already_processed';
                }

                $items = OrderItem::where('order_id', $order->id)
                    ->get();

                if ($items->isEmpty()) {
                    return 'order_has_no_items';
                }

                $products = [];

                // Lock and validate every product before deducting stock.
                foreach ($items as $item) {
                    if (!$item->product_id) {
                        return 'product_unavailable';
                    }

                    $product = Product::withoutGlobalScopes()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        return 'product_unavailable';
                    }

                    if ($product->quantity < $item->quantity) {
                        return 'stock_unavailable';
                    }

                    $products[] = [
                        'product' => $product,
                        'quantity' => (int) $item->quantity,
                    ];
                }

                // Deduct stock only after all products pass validation.
                foreach ($products as $entry) {
                    $entry['product']->decrement(
                        'quantity',
                        $entry['quantity']
                    );
                }

                StripeWebhookEvent::create([
                    'event_id' => $event->id,
                    'event_type' => $event->type,
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $session->amount_total / 100,
                    'currency' => strtoupper($session->currency),
                    'method' => 'stripe',
                    'status' => 'completed',
                    'transaction_id' => $session->id,
                    'transaction_data' => [
                        'stripe_event_id' => $event->id,
                        'payment_status' => $session->payment_status,
                        'amount_total' => $session->amount_total,
                        'currency' => $session->currency,
                    ],
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                ]);

                return 'processed';
            });
        } catch (QueryException $e) {
            if (
                StripeWebhookEvent::where('event_id', $event->id)->exists()
            ) {
                Log::info('Stripe webhook: duplicate event ignored', [
                    'event_id' => $event->id,
                ]);

                return response('Event already processed.', 200);
            }

            report($e);

            return response('Webhook processing failed.', 500);
        } catch (\Throwable $e) {
            report($e);

            return response('Webhook processing failed.', 500);
        }

        if (
            $result === 'duplicate_event' ||
            $result === 'already_processed'
        ) {
            return response('Payment already processed.', 200);
        }

        if ($result === 'order_not_found') {
            return response('Order not found.', 404);
        }

        if ($result === 'order_mismatch') {
            Log::warning('Stripe webhook: order details mismatch', [
                'event_id' => $event->id,
                'order_id' => $orderId,
                'session_id' => $session->id,
            ]);

            return response('Order details mismatch.', 400);
        }

        if (
            $result === 'order_has_no_items' ||
            $result === 'product_unavailable' ||
            $result === 'stock_unavailable'
        ) {
            Log::critical(
                'Stripe payment succeeded but order requires manual review.',
                [
                    'event_id' => $event->id,
                    'order_id' => $orderId,
                    'session_id' => $session->id,
                    'reason' => $result,
                ]
            );

            return response('Order requires manual review.', 500);
        }

        Log::info('Stripe webhook: order processed', [
            'event_id' => $event->id,
            'order_id' => $orderId,
            'session_id' => $session->id,
        ]);

        return response('Webhook received.', 200);
    }
}

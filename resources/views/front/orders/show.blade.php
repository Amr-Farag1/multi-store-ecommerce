```blade
<x-front-layout title="Order Details">
    <section class="container py-5">
        <h2 class="mb-4">Order Details</h2>

        {{-- Order Information --}}
        <div class="card mb-4">
            <div class="card-body">
                <h4>Order Information</h4>

                <p>
                    <strong>Order Number:</strong>
                    {{ $order->number ?? $order->id }}
                </p>

                <p>
                    <strong>Order Date:</strong>
                    {{ $order->created_at?->format('Y-m-d H:i') ?? 'N/A' }}
                </p>

                <p>
                    <strong>Order Status:</strong>
                    {{ $order->status ?? 'Pending' }}
                </p>

                @if ($delivery)
                    <p>
                        <strong>Delivery Status:</strong>
                        {{ $delivery->status ?? 'Pending' }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Customer Information --}}
        <div class="card mb-4">
            <div class="card-body">
                <h4>Customer Information</h4>

                <p>
                    <strong>Name:</strong>
                    {{ $order->name ?? $order->user?->name ?? 'Guest Customer' }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $order->email ?? $order->user?->email ?? 'N/A' }}
                </p>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="mb-3">Ordered Products</h4>

                @if ($order->items && $order->items->count())
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            {{ $item->product?->name ?? $item->product_name ?? 'Product unavailable' }}
                                        </td>

                                        <td>
                                            {{ number_format((float) $item->price, 2) }}
                                        </td>

                                        <td>{{ $item->quantity }}</td>

                                        <td>
                                            {{ number_format(
                                                (float) $item->price * (int) $item->quantity,
                                                2
                                            ) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No products found for this order.</p>
                @endif
            </div>
        </div>

        {{-- Order Total --}}
        <div class="card mb-4">
            <div class="card-body">
                <h4>
                    Total:
                    {{ number_format((float) ($order->total ?? 0), 2) }}
                </h4>
            </div>
        </div>

        <a href="{{ route('home') }}" class="btn btn-secondary">
            Continue Shopping
        </a>
    </section>
</x-front-layout>

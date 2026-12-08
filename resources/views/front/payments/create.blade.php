<x-front-layout title="Order Payment">
    <div class="account-login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">

                    <div class="card shadow-sm p-4">
                        <h3 class="mb-3">Complete Your Payment</h3>

                        <p class="mb-2">
                            Order #{{ $order->id }}
                        </p>

                        <p class="mb-4">
                            Total:
                            <strong>${{ number_format($order->total, 2) }}</strong>
                        </p>

                        @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif

                        <div id="payment-error"
                            class="alert alert-danger"
                            style="display: none;"></div>

                        <div id="checkout">
                            <p>Loading secure payment form...</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>




@push('scripts')
<script src="https://js.stripe.com/dahlia/stripe.js"></script>
    <script>
        const stripe = Stripe(
            @json(config('services.stripe.publishable_key'))
        );

        async function initializeCheckout() {
            const checkoutContainer = document.getElementById('checkout');
            const errorContainer = document.getElementById('payment-error');

            try {
                const fetchClientSecret = async () => {
                    const response = await fetch(
                        @json(route('stripe.checkout', ['order' => $order->id])),
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            },
                            body: JSON.stringify({})
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || data.error || !data.clientSecret) {
                        throw new Error(
                            data.message ||
                            data.error ||
                            'Unable to create checkout session.'
                        );
                    }

                    return data.clientSecret;
                };

                const checkout = await stripe.createEmbeddedCheckoutPage({
                    fetchClientSecret
                });

                checkoutContainer.innerHTML = '';
                checkout.mount('#checkout');

            } catch (error) {
                console.error('Stripe Checkout error:', error);

                errorContainer.textContent =
                    error.message || 'Unable to load payment form.';

                errorContainer.style.display = 'block';
                checkoutContainer.innerHTML = '';
            }
        }

        initializeCheckout();
    </script>
@endpush

</x-front-layout>

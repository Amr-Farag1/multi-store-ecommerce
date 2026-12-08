
<x-front-layout title="Success">
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm text-center p-4">

                @if(isset($paymentConfirmed) && $paymentConfirmed) <div class="mb-3">
                    <span class="text-success" style="font-size: 64px;">
                        &#10004;
                    </span>
                </div>

                <h2 class="text-success mb-3">
                    Payment Successful!
                </h2>

                <p class="text-muted">
                    Your payment has been confirmed successfully.
                </p>

                <div class="bg-light rounded p-3 my-3">
                    <p class="mb-2">
                        <strong>Order Number:</strong>
                        #{{ $order->id }}
                    </p>

                    <p class="mb-0">
                        <strong>Payment Status:</strong>
                        <span class="badge bg-success">Paid</span>
                    </p>
                </div>
                @else
                <div class="mb-3">
                    <span class="text-warning" style="font-size: 64px;">
                        &#8987;
                    </span>
                </div>

                <h2 class="text-warning mb-3">
                    Payment Verification Pending
                </h2>

                <p class="text-muted">
                    Your payment is being verified. Please refresh this
                    page shortly.
                </p>

                @if(isset($order))
                <p>
                    <strong>Order Number:</strong>
                    #{{ $order->id }}
                </p>
                @endif
                @endif

                <a href="{{ url('/') }}" class="btn btn-primary mt-3">
                    Back to Store
                </a>

            </div>
        </div>
    </div>
</div>
</x-front-layout>

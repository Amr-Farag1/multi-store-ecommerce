<x-front-layout title="Confirm Password">

    <!-- Start Account Login Area -->
    <div class="account-login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">

                    <form class="card login-form" method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="card-body">

                            <div class="title">
                                <h3>Confirm Password</h3>
                                <p>
                                    This is a secure area of the application.
                                    Please confirm your password before continuing.
                                </p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div class="form-group input-group">
                                <label for="password">Password</label>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    required
                                    autocomplete="current-password"
                                    autofocus
                                    placeholder="Enter your password">
                            </div>

                            <div class="button">
                                <button class="btn" type="submit">
                                    Confirm Password
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- End Account Login Area -->

</x-front-layout>

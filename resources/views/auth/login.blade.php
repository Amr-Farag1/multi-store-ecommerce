
<x-guest-layout>
    <div class="admin-login-page">
        <div class="login-card">

            {{-- Left Branding Section --}}
            <div class="login-brand">
                <div class="login-brand-icon">
                    <i class="fas fa-store"></i>
                </div>

                <h1>Local Store</h1>
                <p>Admin Panel</p>

                <div class="login-cart">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>

            {{-- Right Login Form --}}
            <div class="login-form-section">
                <h2>Admin Login</h2>
                <p class="login-subtitle">
                    Sign in to access the dashboard
                </p>

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf

                    {{-- Email / Phone / Username --}}
                    <div class="form-group">
                        <label for="email">
                            Email / Phone / Username
                        </label>

                        <input
                            id="email"
                            class="form-control"
                            type="text"
                            name="{{ config('fortify.username') }}"
                            value="{{ old(config('fortify.username')) }}"
                            placeholder="Enter your email, phone or username"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        <x-input-error
                            :messages="$errors->get(config('fortify.username'))"
                            class="error-message"
                        />
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            id="password"
                            class="form-control"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="error-message"
                        />
                    </div>

                    {{-- Remember Me --}}
                    <div class="remember-row">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                        >

                        <label for="remember_me">Remember me</label>
                    </div>

                    {{-- Login Button --}}
                    <button type="submit" class="login-button">
                        <i class="fas fa-sign-in-alt"></i>
                        &nbsp; Login
                    </button>

                    {{-- Forgot Password --}}
                    @if (Route::has('password.request'))
                        <a
                            class="forgot-password"
                            href="{{ route('password.request') }}"
                        >
                            Forgot your password?
                        </a>
                    @endif
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>

<x-layouts.app title="Login">
    <h1>Sign In</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <x-form-input name="email" label="Email Address" type="email" autocomplete="email" />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" />

        <button type="submit" class="btn">Login</button>
    </form>

    <p style="margin-top: 16px;">
        Need an account? <a href="{{ route('register') }}">Register here</a>
    </p>
</x-layouts.app>

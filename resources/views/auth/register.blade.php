<x-layouts.app title="Register">
    <h1>Create Account</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Full Name" autocomplete="name" />
        <x-form-input name="email" label="Email Address" type="email" autocomplete="email" />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" />

        <button type="submit" class="btn">Register</button>
    </form>

    <p style="margin-top: 16px;">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </p>
</x-layouts.app>

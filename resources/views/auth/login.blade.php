<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto mt-4 sm:mt-8">
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Sign In</h1>
            <p class="mt-1 text-sm text-slate-500">Access your Training Institute dashboard.</p>

            <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <x-form-input name="email" label="Email Address" type="email" autocomplete="email" placeholder="you@institute.edu.np" />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" placeholder="Enter your password" />

                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition cursor-pointer">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                    Register
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>

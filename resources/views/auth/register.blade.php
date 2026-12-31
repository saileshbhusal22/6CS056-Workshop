<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto mt-4 sm:mt-8">
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Create Account</h1>
            <p class="mt-1 text-sm text-slate-500">Register as a staff member to manage courses and students.</p>

            <form action="{{ route('register.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <x-form-input name="name" label="Full Name" autocomplete="name" placeholder="Sailesh Bhusal" />
                <x-form-input name="email" label="Email Address" type="email" autocomplete="email" placeholder="you@institute.edu.np" />
                <x-form-input name="password" label="Password" type="password" autocomplete="new-password" placeholder="Minimum 8 characters" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" placeholder="Repeat password" />

                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition cursor-pointer">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already registered?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>

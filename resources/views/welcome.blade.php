<x-layouts.app title="Home">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-6 sm:p-10 text-center max-w-3xl mx-auto">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 mb-4">
            6CS056 Full-Stack Web Application
        </span>
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-slate-900">
            Training Institute Management System
        </h1>
        <p class="mt-3 text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
            Manage courses, student records, role-based access, and live asynchronous search with a responsive mobile-first interface.
        </p>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="w-full sm:w-auto inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Browse Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="w-full sm:w-auto inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-slate-100 text-slate-800 border border-slate-300 hover:bg-slate-200 transition">
                    View Students
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="w-full sm:w-auto inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}"
                   class="w-full sm:w-auto inline-flex justify-center items-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-slate-100 text-slate-800 border border-slate-300 hover:bg-slate-200 transition">
                    Create Account
                </a>
            @endauth
        </div>
    </div>
</x-layouts.app>

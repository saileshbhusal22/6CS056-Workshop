<header class="bg-slate-900 text-white shadow-sm">
    <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white hover:text-indigo-300 transition">
            Training Institute Portal
        </a>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-sm">
            <a href="{{ route('home') }}"
               class="px-3 py-1.5 rounded-md font-medium transition {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                Home
            </a>

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request()->routeIs('courses.*') ? 'bg-indigo-600 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request()->routeIs('students.*') ? 'bg-indigo-600 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Students
                </a>

                <span class="hidden sm:inline-block text-xs text-slate-300 bg-slate-800 px-2.5 py-1 rounded-full">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-md font-medium text-rose-200 hover:bg-rose-600 hover:text-white transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request()->routeIs('register') ? 'bg-indigo-600 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request()->routeIs('login') ? 'bg-indigo-600 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </nav>
</header>

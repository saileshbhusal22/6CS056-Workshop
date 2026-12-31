<nav class="topbar">
    <a href="{{ route('home') }}" class="brand">Training Institute Portal</a>

    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Home
        </a>

        @auth
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <span style="color: #94a3b8; font-size: 13px; margin-left: 10px;">
                Signed in as {{ auth()->user()->name }} ({{ auth()->user()->role }})
            </span>
            <form action="{{ route('logout') }}" method="POST" class="inline-action" style="margin-left: 6px;">
                @csrf
                <button type="submit" class="btn btn-danger" style="padding: 5px 11px; font-size: 13px;">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="{{ request()->routeIs('register') ? 'active' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="{{ request()->routeIs('login') ? 'active' : '' }}">
                Login
            </a>
        @endguest
    </div>
</nav>

<nav class="topbar">
    <a href="{{ route('home') }}" class="brand">Training Institute Portal</a>

    <div>
        <a href="{{ route('students.index') }}"
           class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>
        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
    </div>
</nav>

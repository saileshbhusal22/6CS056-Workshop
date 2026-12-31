<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>
    <p>Manage institute students and training courses from a single MVC dashboard.</p>

    <p style="margin-top: 20px;">
        <a href="{{ route('students.index') }}" class="btn">Manage Students</a>
        <a href="{{ route('courses.index') }}" class="btn" style="margin-left: 10px;">Manage Courses</a>
    </p>
</x-layouts.app>

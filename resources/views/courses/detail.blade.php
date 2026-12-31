<x-layouts.app title="Course Details">
    <h1>Course Details</h1>

    <p><strong>ID:</strong> {{ $courseRecord->id }}</p>
    <p><strong>Course Name:</strong> {{ $courseRecord->name }}</p>
    <p><strong>Description:</strong> {{ $courseRecord->description ?? 'N/A' }}</p>
    <p><strong>Duration:</strong> {{ $courseRecord->duration }} weeks</p>
    <p><strong>Fee:</strong> Rs. {{ number_format($courseRecord->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $courseRecord->difficulty }}</p>
    <p><strong>Active:</strong> {{ $courseRecord->is_active ? 'Yes' : 'No' }}</p>

    <div style="margin-top: 18px;">
        <a href="{{ route('courses.edit', $courseRecord) }}" class="btn">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>
</x-layouts.app>

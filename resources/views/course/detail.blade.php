<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Details</title>
</head>
<body>
    <h1>Course Details</h1>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <p><strong>ID:</strong> {{ $courseRecord->id }}</p>
    <p><strong>Course Name:</strong> {{ $courseRecord->name }}</p>
    <p><strong>Description:</strong> {{ $courseRecord->description }}</p>
    <p><strong>Duration:</strong> {{ $courseRecord->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format($courseRecord->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $courseRecord->difficulty }}</p>
    <p><strong>Active:</strong> {{ $courseRecord->is_active ? 'Yes' : 'No' }}</p>

    <a href="/courses/{{ $courseRecord->id }}/edit">Edit Course</a> |
    <a href="/courses">Back to Courses Catalog</a>
</body>
</html>

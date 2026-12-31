<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
</head>
<body>
    <h1>Student Profile</h1>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <p><strong>ID:</strong> {{ $studentRecord->id }}</p>
    <p><strong>Full Name:</strong> {{ $studentRecord->name }}</p>
    <p><strong>Email:</strong> {{ $studentRecord->email }}</p>
    <p><strong>Phone:</strong> {{ $studentRecord->phone }}</p>
    <p><strong>Address:</strong> {{ $studentRecord->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $studentRecord->date_of_birth }}</p>

    <a href="/students/{{ $studentRecord->id }}/edit">Edit Student</a> |
    <a href="/students">Back to Students Directory</a>
</body>
</html>

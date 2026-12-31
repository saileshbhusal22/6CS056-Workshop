<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses Catalog</title>
</head>
<body>
    <h1>Courses Catalog</h1>

    <p>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a>
    </p>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <p><a href="/courses/create">+ Add New Course</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courseRecords as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->duration }} weeks</td>
                    <td>{{ number_format($item->fee, 2) }}</td>
                    <td>{{ $item->difficulty }}</td>
                    <td>{{ $item->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="/courses/{{ $item->id }}">View</a> |
                        <a href="/courses/{{ $item->id }}/edit">Edit</a> |
                        <form action="/courses/{{ $item->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No course records available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

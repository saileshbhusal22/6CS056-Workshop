<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Directory</title>
</head>
<body>
    <h1>Students Directory</h1>

    <p>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a>
    </p>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <p><a href="/students/create">+ Add New Student</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($studentRecords as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->phone }}</td>
                    <td>
                        <a href="/students/{{ $item->id }}">View</a> |
                        <a href="/students/{{ $item->id }}/edit">Edit</a> |
                        <form action="/students/{{ $item->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No student records available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

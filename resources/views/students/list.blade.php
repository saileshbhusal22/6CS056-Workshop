<x-layouts.app title="Students">
    <h1>Students Directory</h1>
    <a href="{{ route('students.create') }}" class="btn">Add Student</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($studentList as $studentItem)
                <tr>
                    <td>{{ $studentItem->id }}</td>
                    <td>{{ $studentItem->name }}</td>
                    <td>{{ $studentItem->email }}</td>
                    <td>{{ $studentItem->phone }}</td>
                    <td>
                        <a href="{{ route('students.show', $studentItem) }}">View</a>
                        <a href="{{ route('students.edit', $studentItem) }}" style="margin: 0 8px;">Edit</a>
                        <x-delete-form :action="route('students.destroy', $studentItem)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>

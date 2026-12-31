<x-layouts.app title="Courses">
    <h1>Courses Catalog</h1>
    <a href="{{ route('courses.create') }}" class="btn">Add Course</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courseList as $courseItem)
                <tr>
                    <td>{{ $courseItem->id }}</td>
                    <td>{{ $courseItem->name }}</td>
                    <td>{{ $courseItem->duration }} weeks</td>
                    <td>Rs. {{ number_format($courseItem->fee, 2) }}</td>
                    <td>{{ $courseItem->difficulty }}</td>
                    <td>{{ $courseItem->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $courseItem) }}">View</a>
                        <a href="{{ route('courses.edit', $courseItem) }}" style="margin: 0 8px;">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $courseItem)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>

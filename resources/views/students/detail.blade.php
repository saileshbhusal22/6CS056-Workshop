<x-layouts.app title="Student Details">
    <h1>Student Details</h1>

    <p><strong>ID:</strong> {{ $studentRecord->id }}</p>
    <p><strong>Full Name:</strong> {{ $studentRecord->name }}</p>
    <p><strong>Email:</strong> {{ $studentRecord->email }}</p>
    <p><strong>Phone:</strong> {{ $studentRecord->phone }}</p>
    <p><strong>Address:</strong> {{ $studentRecord->address ?? 'N/A' }}</p>
    <p><strong>Date of Birth:</strong> {{ $studentRecord->date_of_birth?->format('d M Y') ?? 'N/A' }}</p>
    <p><strong>Age:</strong> {{ $studentRecord->age ?? 'Not available' }}</p>

    <div style="margin-top: 18px;">
        <a href="{{ route('students.edit', $studentRecord) }}" class="btn">Edit Student</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    </div>
</x-layouts.app>

<x-layouts.app title="Edit Student">
    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $studentRecord) }}" method="POST">
        @csrf
        @method('PUT')

        <x-students.form :studentRecord="$studentRecord" />

        <button type="submit" class="btn">Update Student</button>
        <a href="{{ route('students.show', $studentRecord) }}" class="btn btn-secondary">Cancel</a>
    </form>
</x-layouts.app>

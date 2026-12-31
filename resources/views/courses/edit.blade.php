<x-layouts.app title="Edit Course">
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $courseRecord) }}" method="POST">
        @csrf
        @method('PUT')

        <x-courses.form :courseRecord="$courseRecord" />

        <button type="submit" class="btn">Update Course</button>
        <a href="{{ route('courses.show', $courseRecord) }}" class="btn btn-secondary">Cancel</a>
    </form>
</x-layouts.app>

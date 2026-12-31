<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

    @if($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 12px;">
            <strong>Please resolve the following errors:</strong>
            <ul>
                @foreach($errors->all() as $validationMessage)
                    <li>{{ $validationMessage }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses/{{ $courseRecord->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Course Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $courseRecord->name) }}">
        </div>
        <br>

        <div>
            <label for="description">Description</label><br>
            <textarea id="description" name="description">{{ old('description', $courseRecord->description) }}</textarea>
        </div>
        <br>

        <div>
            <label for="duration">Duration (weeks)</label><br>
            <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $courseRecord->duration) }}">
        </div>
        <br>

        <div>
            <label for="fee">Course Fee</label><br>
            <input type="number" step="0.01" min="0" id="fee" name="fee" value="{{ old('fee', $courseRecord->fee) }}">
        </div>
        <br>

        <div>
            <label for="difficulty">Difficulty Level</label><br>
            <select id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $tier)
                    <option value="{{ $tier }}" {{ old('difficulty', $courseRecord->difficulty) === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $courseRecord->is_active) ? 'checked' : '' }}>
            <label for="is_active">Currently Offered (Active)</label>
        </div>
        <br>

        <button type="submit">Update Course</button>
    </form>

    <br>
    <a href="/courses">Back to Courses Catalog</a>
</body>
</html>

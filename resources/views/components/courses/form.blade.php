@props(['courseRecord'])

@php
    $difficultyLevels = [
        'Easy' => 'Easy',
        'Medium' => 'Medium',
        'Hard' => 'Hard',
    ];
@endphp

<x-form-input name="name" label="Course Name" :value="$courseRecord->name" />
<x-form-textarea name="description" label="Description" rows="3" :value="$courseRecord->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$courseRecord->duration" />
<x-form-input name="fee" label="Course Fee (Rs.)" type="number" step="0.01" min="0" :value="$courseRecord->fee" />
<x-form-select name="difficulty" label="Difficulty Level" :options="$difficultyLevels" :selected="$courseRecord->difficulty" />

<div class="field-group checkbox">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $courseRecord->is_active ?? true))>
    <label for="is_active">Course is currently active</label>
</div>

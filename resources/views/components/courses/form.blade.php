@props(['courseRecord'])

@php
    $difficultyLevels = [
        'Easy' => 'Easy',
        'Medium' => 'Medium',
        'Hard' => 'Hard',
    ];
@endphp

<div class="space-y-4">
    <x-form-input name="name" label="Course Name" :value="$courseRecord->name" />
    <x-form-textarea name="description" label="Description" rows="3" :value="$courseRecord->description" />

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$courseRecord->duration" />
        <x-form-input name="fee" label="Course Fee (Rs.)" type="number" step="0.01" min="0" :value="$courseRecord->fee" />
    </div>

    <x-form-select name="difficulty" label="Difficulty Level" :options="$difficultyLevels" :selected="$courseRecord->difficulty" />

    <div class="flex items-center gap-2.5 pt-1">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1"
               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
               @checked(old('is_active', $courseRecord->is_active ?? true))>
        <label for="is_active" class="text-sm font-medium text-slate-700">Course is currently active</label>
    </div>
</div>

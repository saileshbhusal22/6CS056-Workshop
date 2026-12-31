<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $courseList = Course::latest()->get();

        return view('courses.list', [
            'courseList' => $courseList,
        ]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validatedInput = $request->validate($this->validationRules());
        $validatedInput['is_active'] = $request->boolean('is_active');

        $createdCourse = Course::create($validatedInput);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$createdCourse->name} added successfully!");
    }

    public function show(Course $course)
    {
        return view('courses.detail', [
            'courseRecord' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        return view('courses.edit', [
            'courseRecord' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $validatedInput = $request->validate($this->validationRules());
        $validatedInput['is_active'] = $request->boolean('is_active');

        $course->update($validatedInput);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course details updated successfully!');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course record removed successfully!');
    }

    private function validationRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}

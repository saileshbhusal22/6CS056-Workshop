<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Student CRUD Routes (Workshop 1 - Closure Based)
|--------------------------------------------------------------------------
*/
Route::get('/students', function () {
    $studentRecords = Student::all();

    return view('student.list', [
        'studentRecords' => $studentRecords,
    ]);
});

Route::get('/students/create', function () {
    return view('student.create');
});

Route::post('/students', function (Request $request) {
    $studentPayload = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $createdStudent = Student::create($studentPayload);

    return redirect('/students')
        ->with('success', "Student {$createdStudent->name} added successfully!");
});

Route::get('/students/{studentId}', function ($studentId) {
    $studentRecord = Student::findOrFail($studentId);

    return view('student.detail', [
        'studentRecord' => $studentRecord,
    ]);
});

Route::get('/students/{studentId}/edit', function ($studentId) {
    $studentRecord = Student::findOrFail($studentId);

    return view('student.edit', [
        'studentRecord' => $studentRecord,
    ]);
});

Route::put('/students/{studentId}', function (Request $request, $studentId) {
    $studentRecord = Student::findOrFail($studentId);

    $updatedPayload = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students', 'email')->ignore($studentRecord->id),
        ],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $studentRecord->update($updatedPayload);

    return redirect('/students/' . $studentRecord->id)
        ->with('success', 'Student details updated successfully!');
});

Route::delete('/students/{studentId}', function ($studentId) {
    $studentRecord = Student::findOrFail($studentId);
    $studentRecord->delete();

    return redirect('/students')
        ->with('success', 'Student record removed successfully!');
});

/*
|--------------------------------------------------------------------------
| Course CRUD Routes (Workshop 1 - Closure Based)
|--------------------------------------------------------------------------
*/
Route::get('/courses', function () {
    $courseRecords = Course::all();

    return view('course.list', [
        'courseRecords' => $courseRecords,
    ]);
});

Route::get('/courses/create', function () {
    return view('course.create');
});

Route::post('/courses', function (Request $request) {
    $coursePayload = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        'is_active' => 'boolean',
    ]);

    $coursePayload['is_active'] = $request->boolean('is_active');
    $createdCourse = Course::create($coursePayload);

    return redirect('/courses')
        ->with('success', "Course {$createdCourse->name} added successfully!");
});

Route::get('/courses/{courseId}', function ($courseId) {
    $courseRecord = Course::findOrFail($courseId);

    return view('course.detail', [
        'courseRecord' => $courseRecord,
    ]);
});

Route::get('/courses/{courseId}/edit', function ($courseId) {
    $courseRecord = Course::findOrFail($courseId);

    return view('course.edit', [
        'courseRecord' => $courseRecord,
    ]);
});

Route::put('/courses/{courseId}', function (Request $request, $courseId) {
    $courseRecord = Course::findOrFail($courseId);

    $updatedPayload = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        'is_active' => 'boolean',
    ]);

    $updatedPayload['is_active'] = $request->boolean('is_active');
    $courseRecord->update($updatedPayload);

    return redirect('/courses/' . $courseRecord->id)
        ->with('success', 'Course details updated successfully!');
});

Route::delete('/courses/{courseId}', function ($courseId) {
    $courseRecord = Course::findOrFail($courseId);
    $courseRecord->delete();

    return redirect('/courses')
        ->with('success', 'Course record removed successfully!');
});

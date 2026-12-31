<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $studentList = Student::latest()->get();

        return view('students.list', [
            'studentList' => $studentList,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validatedInput = $request->validate($this->validationRules());
        $createdStudent = Student::create($validatedInput);

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$createdStudent->name} added successfully!");
    }

    public function show(Student $student)
    {
        return view('students.detail', [
            'studentRecord' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'studentRecord' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $validatedInput = $request->validate($this->validationRules($student));
        $student->update($validatedInput);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student details updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student record removed successfully!');
    }

    private function validationRules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}

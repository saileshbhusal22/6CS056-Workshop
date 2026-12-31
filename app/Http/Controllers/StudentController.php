<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.list');
    }

    public function data(Request $request): JsonResponse
    {
        $searchKeyword = trim((string) $request->query('search', ''));
        $requestedPage = max(1, (int) $request->query('page', 1));
        $pageSize = 10;

        $studentQuery = Student::query();

        if ($searchKeyword !== '') {
            $studentQuery->where(function ($subQuery) use ($searchKeyword) {
                $subQuery->where('name', 'like', "%{$searchKeyword}%")
                    ->orWhere('email', 'like', "%{$searchKeyword}%")
                    ->orWhere('phone', 'like', "%{$searchKeyword}%");
            });
        }

        $totalRecords = $studentQuery->count();
        $totalPages = max(1, (int) ceil($totalRecords / $pageSize));
        $currentPage = min($requestedPage, $totalPages);
        $skipRows = ($currentPage - 1) * $pageSize;

        $pagedStudents = $studentQuery
            ->orderByDesc('id')
            ->skip($skipRows)
            ->take($pageSize)
            ->get();

        return response()->json([
            'students' => $pagedStudents,
            'current_page' => $currentPage,
            'last_page' => $totalPages,
            'total' => $totalRecords,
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

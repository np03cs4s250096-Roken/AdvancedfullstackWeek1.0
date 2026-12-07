<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('student.list');
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('student.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('student.detail', ['student' => $student]);
    }

    public function destroy(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    public function edit(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function data(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $search = trim((string) $request->query('search', ''));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'total'        => $total,
        ]);
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}

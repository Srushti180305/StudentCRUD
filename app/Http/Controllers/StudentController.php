<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
  public function index()
{
    $students = Student::all();
    return view('students.index', ['students' => $students]);
}
public function create()
{
    return view('students.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
    ]);

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    return redirect('/students');
}
public function edit(Student $student)
{
    return view('students.edit', ['student' => $student]);
}

public function update(Request $request, Student $student)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            Rule::unique('students', 'email')->ignore($student->id),
        ],
    ]);

    $student->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    return redirect('/students');
}

public function destroy(Student $student)
{
    $student->delete();

    return redirect('/students');
}
}

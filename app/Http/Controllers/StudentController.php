<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //
    public function index()
    {
        $search = request('search');
        $students = Student::when($search, function ($query, $search) {
            $query->whereAny(
                ['name', 'email', 'age', 'phone'],
                'LIKE',
                "%$search%"
            );
        })->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age'   => 'nullable|integer|min:1|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

        public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'age'   => 'nullable|integer|min:1|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student removed successfully!');
    }
}

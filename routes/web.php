<?php

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Show the "create student" form
Route::get('/students/create', function () {
    return view('student.create');
})->name('students.create');

// Handle the form submission to create a student
Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|max:255|unique:students,email',
        'phone'         => 'required|string|max:20',
        'address'       => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
})->name('students.store');

// List all students
Route::get('/students', function () {
    $students = Student::all();

    return view('student.list', ['students' => $students]);
})->name('students.index');

// Show one student's details
Route::get('/students/{student}', function (Student $student) {
    return view('student.detail', ['student' => $student]);
})->name('students.show');

// Show the edit form
Route::get('/students/{student}/edit', function (Student $student) {
    return view('student.edit', ['student' => $student]);
})->name('students.edit');

// Handle the edit form submission
Route::put('/students/{student}', function (Request $request, Student $student) {
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|max:255|unique:students,email,' . $student->id,
        'phone'         => 'required|string|max:20',
        'address'       => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect()->route('students.index')
        ->with('success', "Student {$student->name} updated successfully!");
})->name('students.update');

// Delete a student
Route::delete('/students/{student}', function (Student $student) {
    $student->delete();

    return redirect()->route('students.index')
        ->with('success', 'Student deleted successfully!');
})->name('students.destroy');
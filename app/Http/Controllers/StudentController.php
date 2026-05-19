<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'nullable|integer|min:1|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'The student name is required.',
            'name.max' => 'The student name must not exceed 100 characters.',

            'age.integer' => 'The age must be a number.',
            'age.min' => 'The age must be at least 1.',
            'age.max' => 'The age must not be more than 100.',

            'email.required' => 'The email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.max' => 'The email must not exceed 100 characters.',

            'phone_number.max' => 'The phone number must not exceed 20 characters.',

            'address.max' => 'The address must not exceed 255 characters.',

            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 6 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        User::create([
            'name' => $validated['name'],
            'age' => $validated['age'] ?? null,
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    public function show(User $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(User $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'nullable|integer|min:1|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $student->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ], [
            'name.required' => 'The student name is required.',
            'name.max' => 'The student name must not exceed 100 characters.',

            'age.integer' => 'The age must be a number.',
            'age.min' => 'The age must be at least 1.',
            'age.max' => 'The age must not be more than 100.',

            'email.required' => 'The email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.max' => 'The email must not exceed 100 characters.',

            'phone_number.max' => 'The phone number must not exceed 20 characters.',

            'address.max' => 'The address must not exceed 255 characters.',
        ]);

        $student->update([
            'name' => $validated['name'],
            'age' => $validated['age'] ?? null,
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(User $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
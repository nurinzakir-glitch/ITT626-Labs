<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // Display all subjects
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    // Show create form
    public function create()
    {
        return view('subjects.create');
    }

    // Store new subject
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:10|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:100',
            'lecturer_name' => 'nullable|string|max:100',
        ], [
            'subject_code.required' => 'The subject code is required.',
            'subject_code.unique' => 'This subject code already exists.',
            'subject_code.max' => 'The subject code must not exceed 10 characters.',
            'subject_name.required' => 'The subject name is required.',
            'subject_name.max' => 'The subject name must not exceed 100 characters.',
            'lecturer_name.max' => 'The lecturer name must not exceed 100 characters.',
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully!');
    }

    // View one subject
    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    // Show edit form
    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    // Update subject
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:10|unique:subjects,subject_code,' . $subject->id,
            'subject_name' => 'required|string|max:100',
            'lecturer_name' => 'nullable|string|max:100',
        ], [
            'subject_code.required' => 'The subject code is required.',
            'subject_code.unique' => 'This subject code already exists.',
            'subject_code.max' => 'The subject code must not exceed 10 characters.',
            'subject_name.required' => 'The subject name is required.',
            'subject_name.max' => 'The subject name must not exceed 100 characters.',
            'lecturer_name.max' => 'The lecturer name must not exceed 100 characters.',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully!');
    }

    // Delete subject
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\LecturerGroup;
use Illuminate\Http\Request;

class LecturerGroupController extends Controller
{
    public function index()
    {
        $lecturerGroups = LecturerGroup::all();
        return view('groups.index', compact('lecturerGroups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'part' => 'required|string|max:50',
        ], [
            'name.required' => 'The lecturer group name is required.',
            'name.max' => 'The lecturer group name must not exceed 100 characters.',
            'part.required' => 'The part is required.',
            'part.max' => 'The part must not exceed 50 characters.',
        ]);

        LecturerGroup::create($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Lecturer group created successfully!');
    }

    public function show(LecturerGroup $group)
    {
        $lecturer_group = $group;
        return view('groups.show', compact('lecturer_group'));
    }

    public function edit(LecturerGroup $group)
    {
        $lecturer_group = $group;
        return view('groups.edit', compact('lecturer_group'));
    }

    public function update(Request $request, LecturerGroup $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'part' => 'required|string|max:50',
        ], [
            'name.required' => 'The lecturer group name is required.',
            'name.max' => 'The lecturer group name must not exceed 100 characters.',
            'part.required' => 'The part is required.',
            'part.max' => 'The part must not exceed 50 characters.',
        ]);

        $group->update($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Lecturer group updated successfully!');
    }

    public function destroy(LecturerGroup $group)
    {
        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Lecturer group deleted successfully!');
    }
}
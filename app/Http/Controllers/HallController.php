<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;

class HallController extends Controller
{
    public function index()
    {
        $halls = Hall::all();
        return view('halls.index', compact('halls'));
    }

    public function create()
    {
        return view('halls.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lecture_hall_name' => 'required|string|max:100|unique:halls,lecture_hall_name',
            'lecture_hall_place' => 'required|string|max:100',
        ], [
            'lecture_hall_name.required' => 'The lecture hall name is required.',
            'lecture_hall_name.unique' => 'This lecture hall name already exists.',
            'lecture_hall_name.max' => 'The lecture hall name must not exceed 100 characters.',
            'lecture_hall_place.required' => 'The lecture hall place is required.',
            'lecture_hall_place.max' => 'The lecture hall place must not exceed 100 characters.',
        ]);

        Hall::create($validated);

        return redirect()->route('halls.index')
            ->with('success', 'Hall created successfully!');
    }

    public function show(Hall $hall)
    {
        return view('halls.show', compact('hall'));
    }

    public function edit(Hall $hall)
    {
        return view('halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $validated = $request->validate([
            'lecture_hall_name' => 'required|string|max:100|unique:halls,lecture_hall_name,' . $hall->id,
            'lecture_hall_place' => 'required|string|max:100',
        ], [
            'lecture_hall_name.required' => 'The lecture hall name is required.',
            'lecture_hall_name.unique' => 'This lecture hall name already exists.',
            'lecture_hall_name.max' => 'The lecture hall name must not exceed 100 characters.',
            'lecture_hall_place.required' => 'The lecture hall place is required.',
            'lecture_hall_place.max' => 'The lecture hall place must not exceed 100 characters.',
        ]);

        $hall->update($validated);

        return redirect()->route('halls.index')
            ->with('success', 'Hall updated successfully!');
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();

        return redirect()->route('halls.index')
            ->with('success', 'Hall deleted successfully!');
    }
}
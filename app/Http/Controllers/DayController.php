<?php

namespace App\Http\Controllers;

use App\Models\Day;
use Illuminate\Http\Request;

class DayController extends Controller
{
    public function index()
    {
        $days = Day::all();
        return view('days.index', compact('days'));
    }

    public function create()
    {
        return view('days.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day_name' => 'required|string|max:50|unique:days,day_name',
        ], [
            'day_name.required' => 'The day name is required.',
            'day_name.unique' => 'This day already exists.',
            'day_name.max' => 'The day name must not exceed 50 characters.',
        ]);

        Day::create($validated);

        return redirect()->route('days.index')
            ->with('success', 'Day created successfully!');
    }

    public function show(Day $day)
    {
        return view('days.show', compact('day'));
    }

    public function edit(Day $day)
    {
        return view('days.edit', compact('day'));
    }

    public function update(Request $request, Day $day)
    {
        $validated = $request->validate([
            'day_name' => 'required|string|max:50|unique:days,day_name,' . $day->id,
        ], [
            'day_name.required' => 'The day name is required.',
            'day_name.unique' => 'This day already exists.',
            'day_name.max' => 'The day name must not exceed 50 characters.',
        ]);

        $day->update($validated);

        return redirect()->route('days.index')
            ->with('success', 'Day updated successfully!');
    }

    public function destroy(Day $day)
    {
        $day->delete();

        return redirect()->route('days.index')
            ->with('success', 'Day deleted successfully!');
    }
}
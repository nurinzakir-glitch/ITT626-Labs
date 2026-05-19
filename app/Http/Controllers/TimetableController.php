<?php

namespace App\Http\Controllers;

use App\Models\StudentTimetable;
use App\Models\User;
use App\Models\Subject;
use App\Models\Day;
use App\Models\Hall;
use App\Models\LecturerGroup;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        $timetables = StudentTimetable::all();
        return view('timetables.index', compact('timetables'));
    }

    public function create()
    {
        $users = User::all();
        $subjects = Subject::all();
        $days = Day::all();
        $halls = Hall::all();
        $lecturerGroups = LecturerGroup::all();

        return view('timetables.create', compact(
            'users',
            'subjects',
            'days',
            'halls',
            'lecturerGroups'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'day_id' => 'required|exists:days,id',
            'hall_id' => 'required|exists:halls,id',
            'lecturer_group_id' => 'required|exists:lecturer_groups,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
        ], [
            'user_id.required' => 'The student is required.',
            'user_id.exists' => 'The selected student is invalid.',

            'subject_id.required' => 'The subject is required.',
            'subject_id.exists' => 'The selected subject is invalid.',

            'day_id.required' => 'The day is required.',
            'day_id.exists' => 'The selected day is invalid.',

            'hall_id.required' => 'The hall is required.',
            'hall_id.exists' => 'The selected hall is invalid.',

            'lecturer_group_id.required' => 'The lecturer group is required.',
            'lecturer_group_id.exists' => 'The selected lecturer group is invalid.',

            'time_from.required' => 'The start time is required.',
            'time_from.date_format' => 'The start time must be in HH:MM format.',

            'time_to.required' => 'The end time is required.',
            'time_to.date_format' => 'The end time must be in HH:MM format.',
            'time_to.after' => 'The end time must be after the start time.',
        ]);

        // Check if the selected hall is already booked on the same day and overlapping time
        $hallConflict = StudentTimetable::where('hall_id', $validated['hall_id'])
            ->where('day_id', $validated['day_id'])
            ->where(function ($query) use ($validated) {
                $query->where('time_from', '<', $validated['time_to'])
                      ->where('time_to', '>', $validated['time_from']);
            })
            ->exists();

        if ($hallConflict) {
            return back()
                ->with('error', 'This hall is already booked at the selected day and time.')
                ->withInput();
        }

        StudentTimetable::create($validated);

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable created successfully!');
    }

    public function show(StudentTimetable $timetable)
    {
        return view('timetables.show', compact('timetable'));
    }

    public function edit(StudentTimetable $timetable)
    {
        $users = User::all();
        $subjects = Subject::all();
        $days = Day::all();
        $halls = Hall::all();
        $lecturerGroups = LecturerGroup::all();

        return view('timetables.edit', compact(
            'timetable',
            'users',
            'subjects',
            'days',
            'halls',
            'lecturerGroups'
        ));
    }

    public function update(Request $request, StudentTimetable $timetable)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'day_id' => 'required|exists:days,id',
            'hall_id' => 'required|exists:halls,id',
            'lecturer_group_id' => 'required|exists:lecturer_groups,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
        ], [
            'user_id.required' => 'The student is required.',
            'user_id.exists' => 'The selected student is invalid.',

            'subject_id.required' => 'The subject is required.',
            'subject_id.exists' => 'The selected subject is invalid.',

            'day_id.required' => 'The day is required.',
            'day_id.exists' => 'The selected day is invalid.',

            'hall_id.required' => 'The hall is required.',
            'hall_id.exists' => 'The selected hall is invalid.',

            'lecturer_group_id.required' => 'The lecturer group is required.',
            'lecturer_group_id.exists' => 'The selected lecturer group is invalid.',

            'time_from.required' => 'The start time is required.',
            'time_from.date_format' => 'The start time must be in HH:MM format.',

            'time_to.required' => 'The end time is required.',
            'time_to.date_format' => 'The end time must be in HH:MM format.',
            'time_to.after' => 'The end time must be after the start time.',
        ]);

        // Check hall conflict, but ignore the current timetable being edited
        $hallConflict = StudentTimetable::where('hall_id', $validated['hall_id'])
            ->where('day_id', $validated['day_id'])
            ->where('id', '!=', $timetable->id)
            ->where(function ($query) use ($validated) {
                $query->where('time_from', '<', $validated['time_to'])
                      ->where('time_to', '>', $validated['time_from']);
            })
            ->exists();

        if ($hallConflict) {
            return back()
                ->with('error', 'This hall is already booked at the selected day and time.')
                ->withInput();
        }

        $timetable->update($validated);

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable updated successfully!');
    }

    public function destroy(StudentTimetable $timetable)
    {
        $timetable->delete();

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable deleted successfully!');
    }
}
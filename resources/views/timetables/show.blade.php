@extends('layouts.template')

@section('title', 'Timetable Details')
@section('page-title', 'Timetable Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Timetable Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="240">Student</th>
                <td>{{ $timetable->user->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Subject</th>
                <td>{{ $timetable->subject->subject_code ?? '-' }} - {{ $timetable->subject->subject_name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Day</th>
                <td>{{ $timetable->day->day_name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Hall</th>
                <td>{{ $timetable->hall->lecture_hall_name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Lecturer Group</th>
                <td>{{ $timetable->lecturerGroup->name ?? '-' }} - {{ $timetable->lecturerGroup->part ?? '-' }}</td>
            </tr>

            <tr>
                <th>Time From</th>
                <td>{{ $timetable->time_from }}</td>
            </tr>

            <tr>
                <th>Time To</th>
                <td>{{ $timetable->time_to }}</td>
            </tr>
        </table>

        <a href="{{ route('timetables.edit', $timetable->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('timetables.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
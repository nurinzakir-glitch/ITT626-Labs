@extends('layouts.template')

@section('title', 'List of Timetables')
@section('page-title', 'List of Timetables')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Timetables</h3>

        <div class="card-tools">
            <a href="{{ route('timetables.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Timetable
            </a>
        </div>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Day</th>
                        <th>Hall</th>
                        <th>Lecturer Group</th>
                        <th>Time From</th>
                        <th>Time To</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($timetables as $timetable)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $timetable->student->name ?? '-' }}</td>

                            <td>
                                @if($timetable->subject)
                                    {{ $timetable->subject->subject_code }} - {{ $timetable->subject->subject_name }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $timetable->day->day_name ?? '-' }}</td>

                            <td>
                                @if($timetable->hall)
                                    {{ $timetable->hall->lecture_hall_name }} - {{ $timetable->hall->lecture_hall_place }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($timetable->lecturerGroup)
                                    {{ $timetable->lecturerGroup->name }} - {{ $timetable->lecturerGroup->part }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $timetable->time_from }}</td>
                            <td>{{ $timetable->time_to }}</td>

                            <td>
                                <a href="{{ route('timetables.show', $timetable->id) }}" class="btn btn-info btn-sm">
                                    View
                                </a>

                                <a href="{{ route('timetables.edit', $timetable->id) }}" class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('timetables.destroy', $timetable->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this timetable?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No timetables found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>
</div>
@endsection
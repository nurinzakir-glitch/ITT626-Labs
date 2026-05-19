@extends('layouts.template')

@section('title', 'Edit Timetable')
@section('page-title', 'Edit Timetable')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Update Timetable Information</h3>
    </div>

    <div class="card-body">

        {{-- Show validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Show hall conflict error --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('timetables.update', $timetable->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Student <span class="text-danger">*</span>
                </label>

                <select 
                    name="user_id" 
                    class="form-control @error('user_id') is-invalid @enderror"
                >
                    <option value="">-- Select Student --</option>

                    @foreach($users as $user)
                        <option 
                            value="{{ $user->id }}" 
                            {{ old('user_id', $timetable->user_id) == $user->id ? 'selected' : '' }}
                        >
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Subject <span class="text-danger">*</span>
                </label>

                <select 
                    name="subject_id" 
                    class="form-control @error('subject_id') is-invalid @enderror"
                >
                    <option value="">-- Select Subject --</option>

                    @foreach($subjects as $subject)
                        <option 
                            value="{{ $subject->id }}" 
                            {{ old('subject_id', $timetable->subject_id) == $subject->id ? 'selected' : '' }}
                        >
                            {{ $subject->subject_code }} - {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>

                @error('subject_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Day <span class="text-danger">*</span>
                </label>

                <select 
                    name="day_id" 
                    class="form-control @error('day_id') is-invalid @enderror"
                >
                    <option value="">-- Select Day --</option>

                    @foreach($days as $day)
                        <option 
                            value="{{ $day->id }}" 
                            {{ old('day_id', $timetable->day_id) == $day->id ? 'selected' : '' }}
                        >
                            {{ $day->day_name }}
                        </option>
                    @endforeach
                </select>

                @error('day_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Hall <span class="text-danger">*</span>
                </label>

                <select 
                    name="hall_id" 
                    class="form-control @error('hall_id') is-invalid @enderror"
                >
                    <option value="">-- Select Hall --</option>

                    @foreach($halls as $hall)
                        <option 
                            value="{{ $hall->id }}" 
                            {{ old('hall_id', $timetable->hall_id) == $hall->id ? 'selected' : '' }}
                        >
                            {{ $hall->lecture_hall_name }} - {{ $hall->lecture_hall_place }}
                        </option>
                    @endforeach
                </select>

                @error('hall_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Lecturer Group <span class="text-danger">*</span>
                </label>

                <select 
                    name="lecturer_group_id" 
                    class="form-control @error('lecturer_group_id') is-invalid @enderror"
                >
                    <option value="">-- Select Lecturer Group --</option>

                    @foreach($lecturerGroups as $lecturerGroup)
                        <option 
                            value="{{ $lecturerGroup->id }}" 
                            {{ old('lecturer_group_id', $timetable->lecturer_group_id) == $lecturerGroup->id ? 'selected' : '' }}
                        >
                            {{ $lecturerGroup->name }} - {{ $lecturerGroup->part }}
                        </option>
                    @endforeach
                </select>

                @error('lecturer_group_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Time From <span class="text-danger">*</span>
                </label>

                <input 
                    type="time" 
                    name="time_from" 
                    class="form-control @error('time_from') is-invalid @enderror"
                    value="{{ old('time_from', \Carbon\Carbon::parse($timetable->time_from)->format('H:i')) }}"
                >

                @error('time_from')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Time To <span class="text-danger">*</span>
                </label>

                <input 
                    type="time" 
                    name="time_to" 
                    class="form-control @error('time_to') is-invalid @enderror"
                    value="{{ old('time_to', \Carbon\Carbon::parse($timetable->time_to)->format('H:i')) }}"
                >

                @error('time_to')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('timetables.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>
@endsection
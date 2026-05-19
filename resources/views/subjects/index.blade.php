@extends('layouts.template')

@section('title', 'List of Subjects')
@section('page-title', 'List of Subjects')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Subjects</h3>

        <div class="card-tools">
            <a href="{{ route('subjects.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Subject
            </a>
        </div>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Subject Code</th>
                    <th>Subject Name</th>
                    <th>Lecturer Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td>{{ $subject->id }}</td>
                        <td>{{ $subject->subject_code }}</td>
                        <td>{{ $subject->subject_name }}</td>
                        <td>{{ $subject->lecturer_name }}</td>
                        <td>
                            <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this subject?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No subjects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>
</div>
@endsection
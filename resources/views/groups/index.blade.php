@extends('layouts.template')

@section('title', 'List of Lecturer Groups')
@section('page-title', 'List of Lecturer Groups')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Lecturer Groups</h3>

        <div class="card-tools">
            <a href="{{ route('groups.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Lecturer Group
            </a>
        </div>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Part</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lecturerGroups as $lecturerGroup)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lecturerGroup->name }}</td>
                        <td>{{ $lecturerGroup->part }}</td>
                        <td>
                            <a href="{{ route('groups.show', $lecturerGroup->id) }}" class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('groups.edit', $lecturerGroup->id) }}" class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('groups.destroy', $lecturerGroup->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this lecturer group?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No lecturer groups found.</td>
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
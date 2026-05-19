@extends('layouts.template')

@section('title', 'List of Halls')
@section('page-title', 'List of Halls')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Halls</h3>

        <div class="card-tools">
            <a href="{{ route('halls.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Hall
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
                    <th>Lecture Hall Name</th>
                    <th>Lecture Hall Place</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($halls as $hall)
                    <tr>
                        <td>{{ $hall->id }}</td>
                        <td>{{ $hall->lecture_hall_name }}</td>
                        <td>{{ $hall->lecture_hall_place }}</td>
                        <td>
                            <a href="{{ route('halls.show', $hall->id) }}" class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('halls.edit', $hall->id) }}" class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('halls.destroy', $hall->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this hall?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No halls found.</td>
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
@extends('layouts.template')

@section('title', 'List of Days')
@section('page-title', 'List of Days')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Days</h3>

        <div class="card-tools">
            <a href="{{ route('days.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Day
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
                    <th>Day Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($days as $day)
                    <tr>
                        <td>{{ $day->id }}</td>
                        <td>{{ $day->day_name }}</td>
                        <td>
                            <a href="{{ route('days.show', $day->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('days.edit', $day->id) }}" class="btn btn-primary btn-sm">Edit</a>

                            <form action="{{ route('days.destroy', $day->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this day?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No days found.</td>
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
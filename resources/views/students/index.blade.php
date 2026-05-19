@extends('layouts.template')

@section('title', 'List of Students')
@section('page-title', 'List of Students')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Manage Students</h3>

                <div class="card-tools">
                    <a href="{{ route('students.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Add New Student
                    </a>
                </div>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->age }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone_number }}</td>
                                <td>{{ $student->address }}</td>
                                <td>
                                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm">
                                        View
                                    </a>

                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this student?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if ($students->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center">No students found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</div>
@endsection
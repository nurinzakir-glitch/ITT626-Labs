@extends('layouts.template')

@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Student Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="200">Name</th>
                <td>{{ $student->name }}</td>
            </tr>

            <tr>
                <th>Age</th>
                <td>{{ $student->age }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $student->email }}</td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td>{{ $student->phone_number }}</td>
            </tr>

            <tr>
                <th>Address</th>
                <td>{{ $student->address }}</td>
            </tr>
        </table>

        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
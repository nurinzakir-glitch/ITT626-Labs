@extends('layouts.template')

@section('title', 'Subject Details')
@section('page-title', 'Subject Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Subject Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="220">Subject Code</th>
                <td>{{ $subject->subject_code }}</td>
            </tr>

            <tr>
                <th>Subject Name</th>
                <td>{{ $subject->subject_name }}</td>
            </tr>

            <tr>
                <th>Lecturer Name</th>
                <td>{{ $subject->lecturer_name }}</td>
            </tr>
        </table>

        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
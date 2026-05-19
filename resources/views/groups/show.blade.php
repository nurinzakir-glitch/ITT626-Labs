@extends('layouts.template')

@section('title', 'Lecturer Group Details')
@section('page-title', 'Lecturer Group Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Lecturer Group Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="220">Name</th>
                <td>{{ $lecturer_group->name }}</td>
            </tr>

            <tr>
                <th>Part</th>
                <td>{{ $lecturer_group->part }}</td>
            </tr>
        </table>

        <a href="{{ route('groups.edit', $lecturer_group->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('groups.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
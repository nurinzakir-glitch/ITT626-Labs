@extends('layouts.template')

@section('title', 'Hall Details')
@section('page-title', 'Hall Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Hall Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="250">Lecture Hall Name</th>
                <td>{{ $hall->lecture_hall_name }}</td>
            </tr>

            <tr>
                <th>Lecture Hall Place</th>
                <td>{{ $hall->lecture_hall_place }}</td>
            </tr>
        </table>

        <a href="{{ route('halls.edit', $hall->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('halls.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
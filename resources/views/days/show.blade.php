@extends('layouts.template')

@section('title', 'Day Details')
@section('page-title', 'Day Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">View Day Information</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="220">Day Name</th>
                <td>{{ $day->day_name }}</td>
            </tr>
        </table>

        <a href="{{ route('days.edit', $day->id) }}" class="btn btn-primary">
            Edit
        </a>

        <a href="{{ route('days.index') }}" class="btn btn-secondary">
            Back to List
        </a>

    </div>
</div>
@endsection
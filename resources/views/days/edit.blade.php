@extends('layouts.template')

@section('title', 'Edit Day')
@section('page-title', 'Edit Day')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Update Day Information</h3>
    </div>

    <div class="card-body">

        {{-- Show all validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('days.update', $day->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Day Name <span class="text-danger">*</span>
                </label>

                <input 
                    type="text"
                    name="day_name"
                    class="form-control @error('day_name') is-invalid @enderror"
                    value="{{ old('day_name', $day->day_name) }}"
                    placeholder="Example: Monday"
                >

                @error('day_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('days.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
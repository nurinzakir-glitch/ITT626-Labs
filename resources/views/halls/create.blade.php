@extends('layouts.template')

@section('title', 'Create Hall')
@section('page-title', 'Create New Hall')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Hall Form</h3>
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

        <form action="{{ route('halls.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Lecture Hall Name <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="lecture_hall_name" 
                    class="form-control @error('lecture_hall_name') is-invalid @enderror"
                    value="{{ old('lecture_hall_name') }}"
                    placeholder="Example: DK1"
                >

                @error('lecture_hall_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Lecture Hall Place <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="lecture_hall_place" 
                    class="form-control @error('lecture_hall_place') is-invalid @enderror"
                    value="{{ old('lecture_hall_place') }}"
                    placeholder="Example: Block A"
                >

                @error('lecture_hall_place')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Save
            </button>

            <a href="{{ route('halls.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
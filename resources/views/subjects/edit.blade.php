@extends('layouts.template')

@section('title', 'Edit Subject')
@section('page-title', 'Edit Subject')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Update Subject Information</h3>
    </div>

    <div class="card-body">

        {{-- Show all validation errors at the top --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Subject Code <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="subject_code" 
                    class="form-control @error('subject_code') is-invalid @enderror"
                    value="{{ old('subject_code', $subject->subject_code) }}"
                    placeholder="Example: ICT602"
                >

                @error('subject_code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Subject Name <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="subject_name" 
                    class="form-control @error('subject_name') is-invalid @enderror"
                    value="{{ old('subject_name', $subject->subject_name) }}"
                    placeholder="Example: Mobile Technology"
                >

                @error('subject_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Lecturer Name
                </label>

                <input 
                    type="text" 
                    name="lecturer_name" 
                    class="form-control @error('lecturer_name') is-invalid @enderror"
                    value="{{ old('lecturer_name', $subject->lecturer_name) }}"
                    placeholder="Example: Dr. Ahmad"
                >

                @error('lecturer_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
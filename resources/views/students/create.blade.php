@extends('layouts.template')

@section('title', 'Create Student')
@section('page-title', 'Create New Student')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Student Form</h3>
    </div>

    <div class="card-body">

        {{-- Show all validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Name <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="name" 
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Example: Nurin Natasha"
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Age
                </label>

                <input 
                    type="number" 
                    name="age" 
                    class="form-control @error('age') is-invalid @enderror"
                    value="{{ old('age') }}"
                    placeholder="Example: 21"
                    min="1"
                    max="100"
                >

                @error('age')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Email <span class="text-danger">*</span>
                </label>

                <input 
                    type="email" 
                    name="email" 
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="Example: student@example.com"
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Phone Number
                </label>

                <input 
                    type="text" 
                    name="phone_number" 
                    class="form-control @error('phone_number') is-invalid @enderror"
                    value="{{ old('phone_number') }}"
                    placeholder="Example: 0123456789"
                >

                @error('phone_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Address
                </label>

                <input 
                    type="text" 
                    name="address" 
                    class="form-control @error('address') is-invalid @enderror"
                    value="{{ old('address') }}"
                    placeholder="Example: Melaka"
                >

                @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Password <span class="text-danger">*</span>
                </label>

                <input 
                    type="password" 
                    name="password" 
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimum 6 characters"
                >

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Confirm Password <span class="text-danger">*</span>
                </label>

                <input 
                    type="password" 
                    name="password_confirmation" 
                    class="form-control"
                    placeholder="Re-enter password"
                >
            </div>

            <button type="submit" class="btn btn-success">
                Save
            </button>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
@extends('layouts.template')

@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Update Student Information</h3>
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

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Name <span class="text-danger">*</span>
                </label>

                <input 
                    type="text" 
                    name="name" 
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $student->name) }}"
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
                    value="{{ old('age', $student->age) }}"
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
                    value="{{ old('email', $student->email) }}"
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
                    value="{{ old('phone_number', $student->phone_number) }}"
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
                    value="{{ old('address', $student->address) }}"
                    placeholder="Example: Melaka"
                >

                @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
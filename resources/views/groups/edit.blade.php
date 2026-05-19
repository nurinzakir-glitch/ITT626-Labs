@extends('layouts.template')

@section('title', 'Edit Lecturer Group')
@section('page-title', 'Edit Lecturer Group')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Update Lecturer Group Information</h3>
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

        <form action="{{ route('groups.update', $lecturer_group->id) }}" method="POST">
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
                    value="{{ old('name', $lecturer_group->name) }}"
                    placeholder="Example: Group A"
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Part <span class="text-danger">*</span>
                </label>

                <input 
                    type="text"
                    name="part"
                    class="form-control @error('part') is-invalid @enderror"
                    value="{{ old('part', $lecturer_group->part) }}"
                    placeholder="Example: Part 4"
                >

                @error('part')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('groups.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>
@endsection
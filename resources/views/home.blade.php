@extends('layouts.template')

@section('title', 'Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="row">

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3>Students</h3>
                <p>Manage student records</p>
            </div>
            <div class="icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <a href="{{ route('students.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>Subjects</h3>
                <p>Manage subject records</p>
            </div>
            <div class="icon">
                <i class="bi bi-book-fill"></i>
            </div>
            <a href="{{ route('subjects.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>Halls</h3>
                <p>Manage lecture halls</p>
            </div>
            <div class="icon">
                <i class="bi bi-building-fill"></i>
            </div>
            <a href="{{ route('halls.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>Days</h3>
                <p>Manage class days</p>
            </div>
            <div class="icon">
                <i class="bi bi-calendar-week-fill"></i>
            </div>
            <a href="{{ route('days.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3>Lecturer Groups</h3>
                <p>Manage lecturer groups</p>
            </div>
            <div class="icon">
                <i class="bi bi-person-workspace"></i>
            </div>
            <a href="{{ route('groups.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-secondary">
            <div class="inner">
                <h3>Timetables</h3>
                <p>Manage student timetables</p>
            </div>
            <div class="icon">
                <i class="bi bi-table"></i>
            </div>
            <a href="{{ route('timetables.index') }}" class="small-box-footer">
                More info <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

</div>
@endsection
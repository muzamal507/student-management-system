@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Dashboard')

@section('content')

    {{-- Dashboard Cards --}}
    <div class="row">

        {{-- Total Students --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $totalStudents }}</h3>
                    <p>Total Students</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10ZM2 22a10 10 0 0 1 20 0H2Z"/>
                </svg>
            </div>
        </div>

        {{-- Active Students --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $activeStudents }}</h3>
                    <p>Active Students</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>
                </svg>
            </div>
        </div>

        {{-- Inactive Students --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $inactiveStudents }}</h3>
                    <p>Inactive Students</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/>
                </svg>
            </div>
        </div>

        {{-- Trashed Students --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $recentStudents }}</h3>
                    <p>Recently Registered Students</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12ZM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4Z"/>
                </svg>
            </div>
        </div>

    </div>

@endsection

@extends('adminpanel.master')

@section('title', 'Student Profile | Student Management System')
@section('page-heading', 'Student Profile')

@section('content')
    <div class="app-content">
        <div class="container-fluid">

            {{-- Profile Header --}}
            <div class="row">
                <div class="col-md-4 col-lg-3">

                    {{-- Student Profile Card --}}
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile text-center">

                            {{-- Student Profile Image --}}
                            @if($getStudent->profile_image)
                                <img src="{{ asset('storage/' . $getStudent->profile_image) }}" alt="Student Profile"
                                    class="rounded-circle d-block mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;" >
                            @else
                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                                    style="width: 120px; height: 120px; font-size: 2.5rem;">
                                    {{ strtoupper(substr($getStudent->student_name, 0, 1)) }}
                                </div>
                            @endif
                        
                            <h3 class="profile-username text-center">
                                {{ $getStudent->student_name }}
                            </h3>
                        
                            <p class="text-muted text-center">
                                Roll No: {{ $getStudent->roll_number }}
                            </p>
                        
                            <span class="badge {{ $getStudent->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($getStudent->status) }}
                            </span>
                        
                            <hr>
                        
                            {{-- Student Basic Details --}}
                            <ul class="list-group list-group-unbordered text-start">
                        
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Registration No</b>
                                    <span>{{ $getStudent->registration_number ?? 'N/A' }}</span>
                                </li>
                        
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Class</b>
                                    <span>{{ $getStudent->class_name ?? 'N/A' }}</span>
                                </li>
                        
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Admission Date</b>
                                    <span>{{ $getStudent->admission_date ?? 'N/A' }}</span>
                                </li>
                        
                            </ul>
                        
                            <a href="{{ url('/students-list') }}" class="btn btn-secondary w-100 mt-3">
                                <i class="bi bi-arrow-left"></i> Back to Students
                            </a>
                        
                        </div>
                    </div>

                    {{-- About Card --}}
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">Address Information</h3>
                        </div>

                        <div class="card-body">
                            <p class="mb-0">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                {{ $getStudent->address ?? 'No address available' }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Student Details --}}
                <div class="col-md-8 col-lg-9">

                    {{-- Personal Information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-person me-2"></i>
                                Personal Information
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <strong>Student Name</strong>
                                    <p class="text-muted">{{ $getStudent->student_name }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Father Name</strong>
                                    <p class="text-muted">{{ $getStudent->father_name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Gender</strong>
                                    <p class="text-muted">{{ ucfirst($getStudent->gender ?? 'N/A') }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Date of Birth</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->date_of_birth ?? 'N/A' }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Contact Information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-telephone me-2"></i>
                                Contact Information
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <strong>Email Address</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->email ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Phone Number</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->phone_number ?? 'N/A' }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Academic Information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-mortarboard me-2"></i>
                                Academic Information
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <strong>Roll Number</strong>
                                    <p class="text-muted">{{ $getStudent->roll_number }}</p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Registration Number</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->registration_number ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Class</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->class_name ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Admission Date</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->admission_date ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Account Status</strong>
                                    <p>
                                        <span class="badge {{ $getStudent->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($getStudent->status) }}
                                        </span>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Record Information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-clock-history me-2"></i>
                                Record Information
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <strong>Created At</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->created_at?->format('d M, Y h:i A') ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <strong>Last Updated</strong>
                                    <p class="text-muted">
                                        {{ $getStudent->updated_at?->format('d M, Y h:i A') ?? 'N/A' }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

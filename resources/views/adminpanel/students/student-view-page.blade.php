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
                        
                            {{-- <span class="badge {{ $getStudent->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($getStudent->status) }}
                            </span> --}}
                        
                            {{-- Student Basic Details --}}
                            <ul class="list-group list-group-flush text-start small">
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <b>Registration No</b>
                                    <span>{{ $getStudent->registration_number ?? 'N/A' }}</span>
                                </li>
                        
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <b>Class</b>
                                    <span>{{ $getStudent->class_name ?? 'N/A' }}</span>
                                </li>
                        
                                <li class="list-group-item d-flex justify-content-between px-0">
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
                        <div class="card">
                    
                            {{-- Tabs Header --}}
                            <div class="card-header p-0 border-bottom-0">
                                <ul class="nav nav-tabs" id="student-profile-tabs" role="tablist">
                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal"
                                            type="button" role="tab" aria-controls="personal" aria-selected="true">
                    
                                            <i class="bi bi-person me-1"></i>
                                            Personal Information
                                        </button>
                                    </li>
                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic"
                                            type="button" role="tab" aria-controls="academic" aria-selected="false">
                    
                                            <i class="bi bi-mortarboard me-1"></i>
                                            Academic Information
                                        </button>
                                    </li>
                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                                            type="button" role="tab" aria-controls="contact" aria-selected="false">
                    
                                            <i class="bi bi-telephone me-1"></i>
                                            Contact Information
                                        </button>
                                    </li>
                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="record-tab" data-bs-toggle="tab" data-bs-target="#record"
                                            type="button" role="tab" aria-controls="record" aria-selected="false">
                    
                                            <i class="bi bi-clock-history me-1"></i>
                                            Record Information
                                        </button>
                                    </li>
                    
                                </ul>
                            </div>
                    
                            {{-- Tabs Content --}}
                            <div class="card-body">
                    
                                <div class="tab-content" id="student-profile-content">
                    
                                    {{-- Personal Information --}}
                                    <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <strong>Student Name</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->student_name }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
                                                <strong>Father Name</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->father_name ?? 'N/A' }}
                                                </p>
                                            </div>
                    
                                            <div class="col-md-4 mb-3">
                                                <strong>Gender</strong>
                                                <p class="text-muted">
                                                    {{ ucfirst($getStudent->gender ?? 'N/A') }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
                                                <strong>Date of Birth</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->date_of_birth ?? 'N/A' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                    
                                    {{-- Academic Information --}}
                                    <div class="tab-pane fade" id="academic" role="tabpanel" aria-labelledby="academic-tab">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <strong>Roll Number</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->roll_number }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
                                                <strong>Registration Number</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->registration_number ?? 'N/A' }}
                                                </p>
                                            </div>
                    
                                            <div class="col-md-4 mb-3">
                                                <strong>Class</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->class_name ?? 'N/A' }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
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
                    
                                    {{-- Contact Information --}}
                                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <strong>Email Address</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->email ?? 'N/A' }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
                                                <strong>Phone Number</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->phone_number ?? 'N/A' }}
                                                </p>
                                            </div>
                    
                                            <div class="col-md-12 mb-3">
                                                <strong>Address</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->address ?? 'N/A' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                    
                                    {{-- Record Information --}}
                                    <div class="tab-pane fade" id="record" role="tabpanel" aria-labelledby="record-tab">
                                        <div class="row">
                    
                                            <div class="col-md-4 mb-3">
                                                <strong>Created At</strong>
                                                <p class="text-muted">
                                                    {{ $getStudent->created_at?->format('d M, Y h:i A') ?? 'N/A' }}
                                                </p>
                                            </div>
                                            <div class="col-md-5 mb-3"></div>
                    
                                            <div class="col-md-3 mb-3">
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
        </div>
    </div>
@endsection

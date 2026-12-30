@php
    use App\Enums\StudentStatusEnum;
    use App\Enums\GenderEnum;
@endphp
@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Add Student')

@section('content')
    <head>
            <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    </head>
    <div class="container-fluid">
        <div class="col-lg-12 ">
            <div class="card card-info card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Student Registeration Form</div>
                </div>

                <form action="{{ route('student.store') }}" method="POST" id="studentForm" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="studentName" class="form-label">
                                    Student Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="student_name" value="{{ old('student_name') }}"
                                       class="form-control @error('student_name') is-invalid @enderror"
                                       id="studentName" required />
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="fatherName" class="form-label">Father Name</label>
                                <input type="text" name="father_name" value="{{ old('father_name') }}"
                                       class="form-control @error('father_name') is-invalid @enderror"
                                       id="fatherName" />
                                @error('father_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="rollNumber" class="form-label">
                                    Roll Number <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="roll_number" value="{{ old('roll_number') }}"
                                       class="form-control @error('roll_number') is-invalid @enderror"
                                       id="rollNumber" required />
                                @error('roll_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="registerationnumber" class="form-label">Registration Number</label>
                                <input type="text" name="registration_number" value="{{ old('registration_number') }}"
                                       class="form-control @error('registration_number') is-invalid @enderror"
                                       id="registerationnumber" required />
                                @error('registration_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="phoneNumber" class="form-label">Phone Number</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                       class="form-control @error('phone_number') is-invalid @enderror"
                                       id="phoneNumber" required />
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="emailAddress" class="form-label">Email Address</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           id="emailAddress" required />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                
                            <div class="col-md-4">
                                <label for="status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status" id="status" required>
                                    <option value="">Choose&hellip;</option>
                                    @foreach (StudentStatusEnum::cases() as $status)
                                        <option value="{{ $status->value }}" {{ old('status') == $status->value ? 'selected' : '' }}>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="gender" class="form-label">
                                    Gender<span class="text-danger">*</span>
                                </label>
                                <select class="form-control @error('gender') is-invalid @enderror" name="gender" id="gender" required>
                                    <option value="">Choose&hellip;</option>
                                    @foreach (GenderEnum::cases() as $gender)
                                        <option value="{{ $gender->value }}" {{ old('gender') == $gender->value ? 'selected' : '' }}>
                                            {{ ucfirst($gender->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="className" class="form-label">
                                    Class Name<span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="class_name" id="className" required>
                                    <option value="">Choose&hellip;</option>
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('class_name') == $i ? 'selected' : '' }}>
                                            Class {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                @error('class_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                       class="form-control @error('date_of_birth') is-invalid @enderror"
                                       id="dateOfBirth" required />
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="admissiondate" class="form-label">Admission Date</label>
                                <input type="date" name="admission_date" value="{{ old('admission_date') }}"
                                       class="form-control @error('admission_date') is-invalid @enderror"
                                       id="admissiondate" required />
                                @error('admission_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-4">
                                <label for="profileImage" class="form-label">Profile Image</label>
                                <input type="file" name="profile_image"
                                       class="form-control @error('profile_image') is-invalid @enderror"
                                       id="profileImage" />
                                @error('profile_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="col-md-12">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">Address</span>
                                    <textarea class="form-control @error('address') is-invalid @enderror"
                                              name="address" id="address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-info" type="submit">Submit form</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"
        integrity="sha384-5JqMv4L/Xa0hfvtF06qboNdhvuYXUku9ZrhZh3bSk8VXF0A/RuSLHpLsSV9Zqhl6"
        crossorigin="anonymous" >
    </script>
    <script>
        (() => {'use strict';
            const forms = document.querySelectorAll('.needs-validation');

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Date of Birth Picker
        flatpickr('#dateOfBirth', {
            dateFormat: 'Y-m-d',
            maxDate: 'today',
            allowInput: true
        });

        // Admission Date Picker
        flatpickr('#admissiondate', {
            dateFormat: 'Y-m-d',
            maxDate: 'today',
            allowInput: true
        });
    </script>
    <script>
        $('#studentForm').on('submit', function(e) {
            e.preventDefault();

            let formdata = new FormData(this);
            $.ajax({
                url: "{{ route('student.store') }}",
                type: 'POST',
                data: formdata,

                processData: false,
                contentType: false,

                success: function(response) {
                    console.log(response.message);

                    // alert(response.message);
                    window.location.href = "{{ route('student.list') }}";
                    $('#studentForm')[0].reset();
                    $('#studentForm').removeClass('was-validated');
                },

                error: function(xhr) {
                    console.log(xhr.responseJSON);

                    if (xhr.status === 422) {
                        console.log(xhr.responseJSON.errors);
                    }
                }
            });

        });
    </script>
@endpush
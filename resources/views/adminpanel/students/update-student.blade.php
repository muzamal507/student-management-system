@php
    use App\Enums\StudentStatusEnum;
    use App\Enums\GenderEnum;
@endphp
@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Update Student')

@section('content')
    <head>
            <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    </head>
    <div class="container-fluid">
        <div class="col-lg-12 ">
            <div class="card card-info card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Update Student Registeration Form</div>
                </div>

                <form action="{{ route('student.update', $student->id) }}" method="POST" id="studentForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <input type="hidden" name="id" value="{{ $student->id }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="studentName" class="form-label">
                                    Student Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="student_name" class="form-control" value="{{ $student->student_name }}" id="studentName" required/>
                                <div class="valid-feedback"> </div>
                            </div>
                            <div class="col-md-4">
                                <label for="fatherName" class="form-label">Father Name</label>
                                <input type="text" name="father_name" class="form-control" value="{{ $student->father_name }}" id="fatherName"/>
                                <div class="valid-feedback"> </div>
                            </div>
                            <div class="col-md-4">
                                <label for="rollNumber" class="form-label">
                                    Roll Number<span class="text-danger">*</span>
                                </label>
                                <input type="number" name="roll_number" class="form-control" value="{{ $student->roll_number }}" id="rollNumber" required />
                                <div class="valid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="registrationnumber" class="form-label">Registeration Number</label>
                                <input type="text" name="registration_number" class="form-control" value="{{ $student->registration_number }}" id="registrationnumber" required />
                                <div class="valid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="phoneNumber" class="form-label">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ $student->phone_number }}" id="phoneNumber" required />
                                <div class="valid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="emailAddress" class="form-label">Email Address</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                                    <input type="email" name="email" class="form-control" value="{{ $student->email }}" id="emailAddress" aria-describedby="inputGroupPrepend" required />
                                    <div class="invalid-feedback">Please choose a username.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label">
                                    Status<span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="status" id="status" required>
                                    <option value="">Choose&hellip;</option>
                                    @foreach (StudentStatusEnum::cases() as $status)
                                        <option value="{{ $status->value }}" {{ old('status', $student->status) == $status->value ? 'selected' : '' }}>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                    </select>
                                <div class="invalid-feedback">Please select a valid status.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="gender" class="form-label">
                                    Gender<span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="gender" id="gender" required>
                                    <option value="">Choose&hellip;</option>
                                    @foreach (GenderEnum::cases() as $gender)
                                        <option value="{{ $gender->value }}"
                                            {{ old('gender', $student->gender) == $gender->value ? 'selected' : '' }}>
                                            {{ ucfirst($gender->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid state.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="className" class="form-label">Class Name
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="class_name" id="className" required>
                                    <option value="">Choose&hellip;</option>
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('class_name', $student->class_name) == $i ? 'selected' : '' }}>
                                            Class {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                <div class="invalid-feedback">Please select a valid state.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ $student->date_of_birth }}" id="dateOfBirth" required />
                                <div class="valid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="admission-date" class="form-label">Admission Date</label>
                                <input type="date" name="admission_date" class="form-control" value="{{ $student->admission_date }}" id="admissiondate" required />
                                <div class="valid-feedback"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="profileImage" class="form-label">Profile Image</label>
                                <input type="file" name="profile_image" class="form-control" value="{{ $student->profile_image }}" id="profileImage" />
                                <div class="valid-feedback"></div>
                            </div>
                            @if ($student->profile_image)
                                <div class="col-md-1 mb-4">
                                    <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Student Profile"
                                        width="100" height="100" style="object-fit: cover; border-radius: 50%;"
                                    >
                                </div>
                            @endif
                            <div class="col-md-12">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">Address</span>
                                    <textarea class="form-control" name="address" aria-label="With textarea">{{ $student->address }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-info" type="submit">Update form</button>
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
                url: $('#studentForm').attr('action'),
                type: 'PUT',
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
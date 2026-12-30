@php
    use App\Enums\StudentStatusEnum;
    use App\Enums\GenderEnum;
@endphp
@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Student List')

@section('content')
  @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css">
  @endpush

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Student List</h3>
                    <div class="card-tools">
                      <div class="input-group input-group-sm" style="width: 16rem">
                          <span class="input-group-text">
                            <i class="bi bi-search" aria-hidden="true"></i>
                          </span>
                          <input id="table-filter" type="search" class="form-control"
                            placeholder="Filter rows&hellip;" aria-label="Filter rows" />
                      </div>
                    </div>
                </div>
                <div class="card-body">
                  
                  {{-- Advance Filters --}}
                  <div class="card mb-3">

                      <div class="card-header">
                          <h3 class="card-title">
                              <i class="bi bi-funnel me-2"></i>
                              Advance Filters
                          </h3>
                      </div>

                      <div class="card-body">

                          <div class="row g-3">

                              {{-- Search --}}
                              <div class="col-md-4">
                                  <label class="form-label">Search Student</label>
                                  <input type="text" id="filter_search" class="form-control" placeholder="Name, email, phone or roll number" >
                              </div>

                              {{-- Gender --}}
                              <div class="col-md-2">
                                  <label class="form-label">Gender</label>
                                  <select id="gender" class="form-control">
                                      <option value="">All Gender</option>
                                      <option value="male">Male</option>
                                      <option value="female">Female</option>
                                  </select>
                              </div>

                              {{-- Status --}}
                              <div class="col-md-2">
                                  <label class="form-label">Status</label>
                                  <select id="status" class="form-control">
                                      <option value="">All Status</option>
                                      <option value="active">Active</option>
                                      <option value="inactive">Inactive</option>
                                  </select>
                              </div>

                              {{-- Admission From --}}
                              <div class="col-md-2">
                                  <label class="form-label">Admission From</label>
                                  <input type="date" id="admission_from" class="form-control" >
                              </div>

                              {{-- Admission To --}}
                              <div class="col-md-2">
                                  <label class="form-label">Admission To</label>
                                  <input type="date" id="admission_to" class="form-control" >
                              </div>

                              {{-- Buttons --}}
                              <div class="col-md-8"></div>
                              <div class="col-md-4 d-flex align-items-end gap-3">
                                  <button type="button" id="apply-filters" class="btn btn-primary btn-sm">
                                      <i class="bi bi-search me-1"></i>
                                      Apply Filters
                                  </button>

                                  <button type="button" id="reset-filters" class="btn btn-secondary btn-sm">
                                      <i class="bi bi-arrow-clockwise me-1"></i>
                                      Reset
                                  </button>

                                  <button type="button" id="export-excel" class="btn btn-success btn-sm">
                                      <i class="bi bi-file-earmark-excel"></i>
                                       Excel
                                  </button>
                              
                                  <button type="button" id="export-pdf" class="btn btn-danger btn-sm">
                                      <i class="bi bi-file-earmark-pdf"></i>
                                       PDF
                                  </button>
                              </div>

                          </div>
                      </div>
                  </div>

                    {{-- Student Table --}}
                    <table id="users-table" class="table table-striped w-100" aria-label="Users">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Picture</th>
                                <th>Name</th>
                                <th>Roll No.</th>
                                <th>Reg. No.</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Class</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Adm. Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')

  <script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.min.js"></script>

  <script>
    $(document).ready(function () {

        // =====================================
        // 1. Get Advance Filter Values
        // =====================================
        function getFilterParams() {
            return {
                filter_search: $('#filter_search').val(),
                gender: $('#gender').val(),
                status: $('#status').val(),
                admission_from: $('#admission_from').val(),
                admission_to: $('#admission_to').val()
            };
        }

        // =====================================
        // 2. Initialize DataTable with AJAX
        // =====================================
        let table = $('#users-table').DataTable({
            ajax: {
                url: "{{ route('students.data') }}",
                type: "GET",
                data: function () {
                    return getFilterParams();
                },
                dataSrc: function (response) {
                    console.log("Students Response:", response);
                    return response.data || [];
                },
                error: function (xhr, error, thrown) {
                    console.error("Students loading error:", error, thrown);
                }
            },
            autoWidth: false,
            pageLength: 10,
            createdRow: function (row) {
                $(row).addClass('align-middle');
            },
            lengthMenu: [10, 25, 50, 100],
            initComplete: function () {
                $('.dt-length select')
                    .removeClass('form-select')
                    .addClass('form-control')
                    .css({ width: 'auto', minWidth: '55px', paddingRight: '1.75rem' });
            },
            columns: [
                // Serial Number
                {
                    data: null,
                    className: "text-center",
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                // Profile Picture
                {
                    data: "profile_image",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function (data) {
                        if (!data) {
                            return '<span class="text-muted">No Image</span>';
                        }
                        return '<img src="{{ asset('storage') }}/' + data + '" alt="Student Image" style="width:45px;height:45px;border-radius:50%;object-fit:cover;" onerror="this.style.display=\'none\'">';
                    }
                },
                // Student Name
                { data: "student_name" },
                // Roll Number
                { data: "roll_number" },
                // Registration Number
                { data: "registration_number" },
                // Email
                { data: "email" },
                // Phone
                { data: "phone_number" },
                // Class
                { data: "class_name" },
                // Gender
                { data: "gender" },
                // Status
                {
                    data: "status",
                    orderable: false,
                    className: "text-center",
                    render: function (data, type, row) {
                        const btnClass = data === "active" ? "btn-success" : "btn-danger";
                        const label = data === "active" ? "Active" : "Inactive";
                        return '<button type="button" class="btn btn-sm ' + btnClass + ' status-toggle-btn" data-id="' + row.id + '" data-status="' + data + '">' + label + '</button>';
                    }
                },
                // Admission Date
                { data: "admission_date" },
                // Action Buttons
                {
                    data: "id",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function (id) {
                        return '<div class="d-flex gap-1 justify-content-center">' +
                            '<a href="{{ url('/student-view-page') }}/' + id + '" class="btn btn-sm btn-info" title="View Student"><i class="bi bi-eye"></i></a>' +
                            '<a href="{{ url('/edit-student') }}/' + id + '" class="btn btn-sm btn-warning" title="Edit Student"><i class="bi bi-pencil-square"></i></a>' +
                            '<button type="button" class="btn btn-sm btn-danger delete-student-btn" data-id="' + id + '" title="Delete Student"><i class="bi bi-trash"></i></button>' +
                            '</div>';
                    }
                }
            ]
        });

        // =====================================
        // 3. Status Toggle AJAX
        // =====================================
        $('#users-table').on('click', '.status-toggle-btn', function () {
            const button = $(this);
            const id = button.data('id');
            const currentStatus = button.data('status');
            const newStatus = currentStatus === "active" ? "inactive" : "active";

            button.prop('disabled', true);

            showConfirm(
                'Do you want to change status?',

                function () {
                    $.ajax({
                        url: "{{ url('/student') }}/" + id + "/change-status",
                        type: "PATCH",
                        data: {
                            status: newStatus
                        },
                        success: function (response) {
                            if (response.success) {
                                showToast(
                                    response.message || 'Operation completed successfully!',
                                    'success'
                                );
                                table.ajax.reload(null, false);
                            }
                        },
                        error: function (xhr) {
                            showToast(
                                xhr.responseJSON?.message || 'Status update failed!',
                                'error'
                            );
                        },
                        complete: function () {
                            button.prop('disabled', false);
                        }
                    });
                },
                "Change Status"
            );
        });

        // =====================================
        // 4. Delete (Trash) Student AJAX
        // =====================================
        $('#users-table').on('click', '.delete-student-btn', function () {
            const button = $(this);
            const id = button.data('id');
            const row = table.row(button.closest('tr'));

            showConfirm(
                'Do you want to restore this student?',

                function () {
                    $.ajax({
                        url: "{{ url('/student') }}/" + id + "/trash",
                        type: "GET",
                        success: function (response) {
                            if (response.success) {
                                row.remove().draw(false);
                                showToast(
                                    response.message || 'Operation completed successfully!',
                                    'success'
                                );
                            }
                        },
                        error: function (xhr) {
                            showAlert(
                                xhr.responseJSON?.message || 'Something went wrong!',
                                'error'
                            );
                        }
                    });
                },
                'Soft Delete'
            );
        });

        // Excel Export
        $('#export-excel').on('click', function () {
            const params = new URLSearchParams(getFilterParams());
            window.location.href = "{{ route('students.export.excel') }}" + "?" + params.toString();
        });

        // PDF Export
        $('#export-pdf').on('click', function () {
            const params = new URLSearchParams(getFilterParams());
            window.location.href = "{{ route('students.export.pdf') }}" + "?" + params.toString();
        });

        // =====================================
        // 5. Apply Advance Filters
        // =====================================
        $('#apply-filters').on('click', function () {
            table.ajax.reload();
        });

        // =====================================
        // 6. Reset Advance Filters
        // =====================================
        $('#reset-filters').on('click', function () {
            $('#filter_search').val('');
            $('#gender').val('');
            $('#status').val('');
            $('#admission_from').val('');
            $('#admission_to').val('');

            table.ajax.reload();
        });

        // =====================================
        // 7. Search on Enter Key
        // =====================================
        $('#filter_search').on('keypress', function (e) {
            if (e.which === 13) {
                $('#apply-filters').click();
            }
        });

        // =====================================
        // 8. Global Table Search
        // =====================================
        $('#table-filter').on('input', function () {
            table.search(this.value).draw();
        });
    });
  </script>

@endpush

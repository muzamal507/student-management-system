@php
    use App\Enums\StudentStatusEnum;
    use App\Enums\GenderEnum;
@endphp
@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Student Trashed List')

@section('content')
  @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css">
  @endpush

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Student Trashed List</h3>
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
                  
                  <div class="table-responsive">
                      <table id="users-table" class="table table-bordered table-striped table-hover w-100" aria-label="Users">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Student Name</th>
                                  <th>Roll No.</th>
                                  <th>Reg. No.</th>
                                  <th>Email</th>
                                  <th>Phone</th>
                                  <th>Class</th>
                                  <th>Gender</th>
                                  <th>Status</th>
                                  <th>Ad. Date</th>
                                  <th>Del. at</th>
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody></tbody>
                      </table>
                  </div>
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
        const table = $('#users-table').DataTable({
            ajax: {
                url: "{{ route('student.trash.data') }}",
                type: "GET",
                dataSrc: function (response) {
                    console.log("Trashed Students Response:", response);
                    return response.data || [];
                },
                error: function (xhr, error, thrown) {
                    console.error("Students loading error:", error, thrown);
                }
            },
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [
                // Serial Number
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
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
                    className: "text-center",
                    render: function (status) {
                        const badgeClass = status === "active" ? "text-bg-success" : "text-bg-danger";
                        return '<span class="badge ' + badgeClass + '">' + status + '</span>';
                    }
                },
                // Admission Date
                { data: "admission_date" },
                // Deleted At
                { data: "deleted_at" },
                // Action Buttons
                {
                    data: "id",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function (id) {
                        return '<div class="d-flex gap-1 justify-content-center">' +
                            '<button type="button" class="btn btn-sm btn-success restore-student-btn" data-id="' + id + '" title="Restore Student"><i class="bi bi-arrow-counterclockwise"></i></button>' +
                            '<button type="button" class="btn btn-sm btn-danger force-delete-student-btn" data-id="' + id + '" title="Permanent Delete"><i class="bi bi-trash"></i></button>' +
                            '</div>';
                    }
                }
            ]
        });

        // Restore Student AJAX
        $('#users-table').on('click', '.restore-student-btn', function () {
            if (!confirm("Are you sure you want to restore this student?")) {
                return;
            }

            const button = $(this);
            const id = button.data('id');
            const row = table.row(button.closest('tr'));

            $.ajax({
                url: "{{ url('/student') }}/" + id + "/restore",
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
                    alert(xhr.responseJSON?.message || "Unable to restore student.");
                }
            });
        });

        // Permanent Delete Student AJAX
        $('#users-table').on('click', '.force-delete-student-btn', function () {
            if (!confirm("Are you sure? This student will be permanently deleted!")) {
                return;
            }

            const button = $(this);
            const id = button.data('id');
            const row = table.row(button.closest('tr'));

            $.ajax({
                url: "{{ url('/student') }}/" + id + "/forceDelete",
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
                    alert(xhr.responseJSON?.message || "Unable to delete student.");
                }
            });
        });

        // Global Search
        $('#table-filter').on('input', function () {
            table.search(this.value).draw();
        });
    });
  </script>

@endpush

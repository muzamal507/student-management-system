@php
    use App\Enums\StudentStatusEnum;
    use App\Enums\GenderEnum;
@endphp
@extends('adminpanel.master')

@section('title', 'Dashboard | Student Management System')
@section('page-heading', 'Student Trashed List')

@section('content')
  @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.7.1/dist/css/tabulator_bootstrap5.min.css">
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
                    <div class="d-flex gap-2 mb-3">
                        <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                            Export CSV
                        </button>
                        <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                            Export JSON
                        </button>
                        <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-printer me-1" aria-hidden="true"></i>
                            Print
                        </button>
                    </div>
                    <div id="users-table" aria-label="Users"></div>
                    <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
  
  <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.7.1/dist/js/tabulator.min.js"></script>

  <script>   
    document.addEventListener('DOMContentLoaded', function () {
        const table = new Tabulator('#users-table', {

        // Load only trashed students
        ajaxURL: "{{ route('student.trash.data') }}",

        ajaxConfig: {
            method: "GET",
            headers: {
                "Accept": "application/json"
            }
        },

        ajaxResponse: function (url, params, response) {
            console.log("Trashed Students Response:", response);

            return response.data;
        },

        index: "id",
        layout: "fitColumns",

        pagination: true,
        paginationMode: "local",
        paginationSize: 10,
        paginationSizeSelector: [10, 25, 50, 100],
        initComplete: function () {
            $('.dt-length select')
                .removeClass('form-select')
                .addClass('form-control')
                .css({ width: 'auto', minWidth: '55px', paddingRight: '1.75rem' });
        },

        movableColumns: true,

          columns: [
              // Serial Number
              {
                  title: "#",
                  formatter: "rownum",
                  width: 60,
                  hozAlign: "center"
              },
              // Student Name
              {
                  title: "Student Name",
                  field: "student_name"
              },

              // Father Name
              {
                  title: "Father Name",
                  field: "father_name"
              },

              // Roll Number
              {
                  title: "Roll Number",
                  field: "roll_number"
              },

              // Registration Number
              {
                  title: "Registration Number",
                  field: "registration_number"
              },

              // Email
              {
                  title: "Email",
                  field: "email"
              },

              // Phone
              {
                  title: "Phone",
                  field: "phone_number"
              },

              // Class
              {
                  title: "Class",
                  field: "class_name"
              },

              // Gender
              {
                  title: "Gender",
                  field: "gender"
              },

              // Status
              {
                  title: "Status",
                  field: "status",
                  hozAlign: "center",

                  formatter: function (cell) {
                      const status = cell.getValue();
                      const badge = document.createElement("span");

                      badge.className = "badge " + (status === "active" ? "text-bg-success" : "text-bg-danger");
                      badge.textContent = status;

                      return badge;
                  }
              },
              // Admission Date
              {
                  title: "Admission Date",
                  field: "admission_date"
              },

              {
                  title: "Delete at",
                  field: "deleted_at"
              },

              // Action Buttons              
                {
                    title: "Actions",
                    field: "id",
                    hozAlign: "center",
                    headerSort: false,
                    width: 90,

                    formatter: function (cell) {
                        const id = cell.getValue();
                        const wrapper = document.createElement("div");

                        wrapper.className = "d-flex gap-1 justify-content-center";

                        // Restore Button
                        const restoreBtn = document.createElement("button");

                        restoreBtn.type = "button";
                        restoreBtn.className = "btn btn-sm btn-success";
                        restoreBtn.innerHTML = '<i class="bi bi-arrow-counterclockwise"></i>';
                        restoreBtn.title = "Restore Student";

                        restoreBtn.addEventListener("click", function () {

                            showConfirm(
                                'Do you want to restore this student?',
                                function () {
                                    $.ajax({
                                        url: "{{ url('/student') }}/" + id + "/restore",
                                        type: "GET",
                                        success: function (response) {
                                            if (response.success) {
                                                cell.getRow().delete();
                                                showToast(
                                                    response.message || 'Operation completed successfully!',
                                                    'success'
                                                );
                                            }
                                        },
                                        error: function (xhr) {
                                            showToast(
                                                xhr.responseJSON?.message || 'Unable to restore student.',
                                                'error'
                                            );
                                        }
                                    });
                                },
                                "Restore"
                            );
                        });

                        // Permanent Delete Button
                        const deleteBtn = document.createElement("button");

                        deleteBtn.type = "button";
                        deleteBtn.className = "btn btn-sm btn-danger";
                        deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
                        deleteBtn.title = "Permanent Delete";

                        deleteBtn.addEventListener("click", function () {
                            
                            showConfirm(
                                'Are you sure? This student will be permanently deleted!',

                                function () {

                                    $.ajax({
                                        url: "{{ url('/student') }}/" + id + "/forceDelete",
                                        type: "GET",
                                        success: function (response) {
                                            if (response.success) {
                                                cell.getRow().delete();
                                                showToast(
                                                    response.message || 'Operation completed successfully!',
                                                    'success'
                                                );
                                            }
                                        },
                                        error: function (xhr) {
                                            showToast(
                                                xhr.responseJSON?.message || 'Unable to delete student!',
                                                'error'
                                            );
                                        }
                                    });
                                },
                                "Force Delete"
                            );
                        });

                        wrapper.appendChild(restoreBtn);
                        wrapper.appendChild(deleteBtn);

                        return wrapper;
                    }
                }
          ]
      });

        // AJAX Error
        table.on("dataLoadError", function (error) {
            console.error("Students loading error:", error);
        });

        // Global Search
        document.getElementById("table-filter").addEventListener("input", function () {
            const value = this.value;
            if (value) {
                table.setFilter(function (data) {
                    return Object.values(data).some(function (item) {
                        return String(item ?? "").toLowerCase().includes(value.toLowerCase());
                    });
                });
            } else {
                table.clearFilter();
            }
        });

        document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'users.csv'));
        document.getElementById('export-json').addEventListener('click', () => table.download('json', 'users.json'));
        document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
    });
  </script>

@endpush

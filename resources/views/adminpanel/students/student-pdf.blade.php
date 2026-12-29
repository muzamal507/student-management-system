<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Students Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>

    <h2>Student Management System</h2>

    <p>Students Report</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Father Name</th>
                <th>Roll No</th>
                <th>Registration No</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Class</th>
                <th>Gender</th>
                <th>Status</th>
                <th>Admission Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->student_name }}</td>
                    <td>{{ $student->father_name ?? 'N/A' }}</td>
                    <td>{{ $student->roll_number }}</td>
                    <td>{{ $student->registration_number ?? 'N/A' }}</td>
                    <td>{{ $student->email ?? 'N/A' }}</td>
                    <td>{{ $student->phone_number ?? 'N/A' }}</td>
                    <td>{{ $student->class_name }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ ucfirst($student->status) }}</td>
                    <td>{{ $student->admission_date ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

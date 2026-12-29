<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Enums\StudentStatusEnum;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Exports\StudentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index()
    {
        return view('adminpanel.students.add-student');
    }

    public function show()
    {
        return view('adminpanel.students.student-list');
    }

    public function showTableIndex(Request $request)
    {
        $students = Student::query()
            ->select([
                'id',
                'student_name',
                'father_name',
                'roll_number',
                'registration_number',
                'email',
                'phone_number',
                'class_name',
                'gender',
                'status',
                'date_of_birth',
                'admission_date',
                'profile_image'
            ]);

        // Apply advance filters
        $students = $this->advanceFilter($students, $request);

        // Get filtered records
        $students = $students->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $students 
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string',
            'father_name' => 'nullable|string',
            'roll_number' => [
                            'required', 'integer',
                            Rule::unique('students', 'roll_number'),
                        ],
            'email' => [
                        'nullable', 'email', 'max:255', 
                        Rule::unique('students', 'email'),
                    ],
            'phone_number' => 'nullable|string',
            'registration_number' => 'nullable|string',
            'class_name' => 'required|string',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'nullable|date',
            'admission_date' => 'nullable|date',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Initialize image path as null
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('student-profiles', 'public');
        }

        $data = Student::create([
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'roll_number' => $request->roll_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'registration_number' => $request->registration_number,
            'class_name' => $request->class_name,
            'status' => $request->status,
            'address' => $request->address,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'admission_date' => $request->admission_date,
            'profile_image' => $imagePath,
        ]);

        // Store success message for next request
        session()->flash('success', 'Student created successfully.');
        
        return response()->json([
            'success' => true,
            'message' => 'Student created successfully.',
            'students' => $data
        ]);
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('adminpanel.students.update-student', compact('student'));
    }
    
    public function update(Request $request, $id)
    {
        $data = Student::findOrFail($id);
        $request->validate([
            'student_name' => 'required|string',
            'father_name' => 'nullable|string',
            'roll_number' => [
                            'required', 'integer',
                            Rule::unique('students', 'roll_number')->ignore($id),
                        ],
            'email' => [
                        'nullable', 'email', 'max:255',
                        Rule::unique('students', 'email')->ignore($id),
                    ],
            'phone_number' => 'nullable|string',
            'registration_number' => 'nullable|string',
            'class_name' => 'required|string',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'nullable|date',
            'admission_date' => 'nullable|date',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Keep existing image
        $imagePath = $data->profile_image;

        // Upload new image if selected
        if ($request->hasFile('profile_image')) {

            // Delete old image
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // Store new image
            $imagePath = $request->file('profile_image')->store('student-profiles', 'public');
        }

        $data->update([
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'roll_number' => $request->roll_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'registration_number' => $request->registration_number,
            'class_name' => $request->class_name,
            'status' => $request->status,
            'address' => $request->address,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'admission_date' => $request->admission_date,
            'profile_image' => $imagePath,
        ]);
        
        // Store success message for next request
        session()->flash('success', 'Student updated successfully.');

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully.',
            'students' => $data
        ]);
    }

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $student = Student::findOrFail($id);

        $student->status = $request->status;
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Student status updated successfully!',
            'student' => $student
        ]);
    }

    public function destroy($id)
    {
        $deleteStudent = Student::findOrfail($id);

        // Change student status to inactive
        $deleteStudent->status = 'inactive';
        $deleteStudent->save();

        $deleteStudent->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student record trashed successfully.'
        ]);
    }

    public function showTrashData()
    {
        return view('adminpanel.students.student-trash-page');
    }

    public function trashed(Request $request)
    {
        $students = Student::onlyTrashed()
            ->select(
                'id',
                'student_name',
                'father_name',
                'roll_number',
                'registration_number',
                'email',
                'phone_number',
                'class_name',
                'gender',
                'status',
                'date_of_birth',
                'admission_date',
                'deleted_at'
            )->latest()->get();

        return response()->json([
            'data' => $students
        ]);
    }

    public function restore($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        // Change student status to inactive
        $student->status = 'active';
        $student->save();

        $student->restore();

        return response()->json([
            'success' => true,
            'message' => 'Student trashed record restored successfully.'
        ]);
    }

    public function forceDelete($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        if ($student->profile_image) {

            // Check if image exists in public storage
            if (Storage::disk('public')->exists($student->profile_image)) {

                // Delete profile image
                Storage::disk('public')->delete($student->profile_image);
            }
        }
        $student->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Student Record Permanently deleted successfully.'
        ]);
    }

    public function studentViewPage($id)
    {
        $getStudent = Student::findOrFail($id);

        return view('adminpanel.students.student-view-page', compact('getStudent'));
    }

    // Excel Export
    public function exportExcel(Request $request)
    {
        $students = $this->getExportStudents($request);

        return Excel::download(
            new StudentsExport($students),
            'students.xlsx'
        );
    }

    // PDF Export
    public function exportPdf(Request $request)
    {
        $students = $this->getExportStudents($request);

        $pdf = Pdf::loadView('adminpanel.students.student-pdf', compact('students'));

        return $pdf->setPaper('a4', 'landscape')->download('students.pdf');
    }

    private function advanceFilter($query, Request $request)
    {
        if ($request->filled('filter_search')) {
            $search = $request->input('filter_search');

            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'LIKE', '%' . $search . '%')
                ->orWhere('email', 'LIKE', '%' . $search . '%')
                ->orWhere('phone_number', 'LIKE', '%' . $search . '%')
                ->orWhere('roll_number', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('admission_from')) {
            $query->whereDate('admission_date', '>=', $request->input('admission_from'));
        }

        if ($request->filled('admission_to')) {
            $query->whereDate('admission_date', '<=', $request->input('admission_to'));
        }

        return $query;
    }

    private function getExportStudents(Request $request)
    {
        $students = Student::query();

        $students = $this->advanceFilter($students, $request);

        return $students->latest()->get([
            'id',
            'student_name',
            'father_name',
            'roll_number',
            'registration_number',
            'email',
            'phone_number',
            'class_name',
            'gender',
            'status',
            'admission_date',
        ]);
    }
}

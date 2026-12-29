<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        // Total students (trashed records excluded)
        $totalStudents = Student::count();

        // Active students
        $activeStudents = Student::where('status', 'active')->count();

        // Inactive students
        $inactiveStudents = Student::where('status', 'inactive')->count();

        // Trashed students
        $trashedStudents = Student::onlyTrashed()->count();

        return view('adminpanel.dashboard', compact(
            'totalStudents',
            'activeStudents',
            'inactiveStudents',
            'trashedStudents'
        ));
    }
}

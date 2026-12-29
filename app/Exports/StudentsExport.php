<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected Collection $students;

    public function __construct(Collection $students)
    {
        $this->students = $students;
    }

    public function collection(): Collection
    {
        return $this->students->map(function ($student) {
            return [ 
                'id' => $student->id,
                'student_name' => $student->student_name,
                'father_name' => $student->father_name,
                'roll_number' => $student->roll_number,
                'registration_number' => $student->registration_number,
                'email' => $student->email,
                'phone_number' => $student->phone_number,
                'class_name' => $student->class_name,
                'gender' => $student->gender,
                'status' => $student->status,
                'admission_date' => $student->admission_date,
            ];
        });
    }

    public function headings(): array
    { 
        return [
            'ID',
            'Student Name',
            'Father Name',
            'Roll Number',
            'Registration Number',
            'Email',
            'Phone Number',
            'Class',
            'Gender',
            'Status',
            'Admission Date',
        ];
    }
}

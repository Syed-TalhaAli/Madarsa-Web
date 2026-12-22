<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $courseId = $request->input('course_id');

        $query = Student::with('course')->latest();
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $students = $query->paginate(20)->withQueryString();
        $courses = Course::where('is_active', true)->get();

        return view('admin.students.index', compact('students', 'courses', 'courseId'));
    }

    public function enrollFromAdmission(Admission $admission): RedirectResponse
    {
        if ($admission->status !== 'approved') {
            return back()->with('error', 'Only approved admission applications can be enrolled.');
        }

        if ($admission->student()->exists()) {
            return back()->with('error', "Application {$admission->application_number} is already enrolled as a student.");
        }

        $student = Student::create([
            'admission_id' => $admission->id,
            'course_id' => $admission->course_id,
            'student_name' => $admission->student_name,
            'date_of_birth' => $admission->date_of_birth,
            'gender' => $admission->gender,
            'b_form_or_cnic' => $admission->b_form_or_cnic,
            'guardian_name' => $admission->guardian_name,
            'guardian_cnic' => $admission->guardian_cnic,
            'phone' => $admission->phone,
            'whatsapp' => $admission->whatsapp,
            'address' => $admission->address,
            'enrolled_at' => now()->toDateString(),
            'status' => 'active',
        ]);

        return back()->with('success', "{$student->student_name} enrolled with Roll #{$student->roll_number}.");
    }

    public function updateStatus(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,graduated,withdrawn'],
        ]);

        $student->update($validated);

        return back()->with('success', "Student {$student->roll_number} status updated to {$student->status}.");
    }
}
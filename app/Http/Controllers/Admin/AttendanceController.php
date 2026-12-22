<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());
        $month = $request->input('month', Carbon::parse($date)->format('Y-m'));
        $courseId = $request->input('course_id');

        $courses = Course::where('is_active', true)->orderBy('title')->get();

        $students = Student::with('course')
            ->where('status', 'active')
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->orderBy('roll_number')
            ->get();

        // Daily sheet records
        $existingRecords = Attendance::whereDate('attendance_date', $date)
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->get()
            ->keyBy('student_id');

        $summary = [
            'present' => $existingRecords->where('status', 'present')->count(),
            'absent' => $existingRecords->where('status', 'absent')->count(),
            'leave' => $existingRecords->where('status', 'leave')->count(),
        ];

        // Monthly attendance records per student
        $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
        $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        $monthRecords = Attendance::whereBetween('attendance_date', [$monthStart, $monthEnd])
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->get()
            ->groupBy('student_id');

        $monthlyReport = $students->map(function (Student $student) use ($monthRecords) {
            $records = $monthRecords->get($student->id, collect());
            $present = $records->where('status', 'present')->count();
            $absent = $records->where('status', 'absent')->count();
            $leave = $records->where('status', 'leave')->count();
            $total = $records->count();
            $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;

            return [
                'student' => $student,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'total' => $total,
                'percentage' => $percentage,
            ];
        });

        return view('admin.attendance.index', compact(
            'students',
            'courses',
            'date',
            'month',
            'courseId',
            'existingRecords',
            'summary',
            'monthlyReport'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'records' => ['required', 'array'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.course_id' => ['required', 'exists:courses,id'],
            'records.*.status' => ['required', 'in:present,absent,leave'],
            'records.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['records'] as $row) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'course_id' => $row['course_id'],
                    'status' => $row['status'],
                    'remarks' => $row['remarks'] ?? null,
                ]
            );
        }

        $month = Carbon::parse($validated['attendance_date'])->format('Y-m');

        return redirect()
            ->route('admin.attendance.index', [
                'date' => $validated['attendance_date'],
                'month' => $month,
            ])
            ->with('success', "Attendance saved for {$validated['attendance_date']}.");
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $month = $request->input('month', now()->format('Y-m'));
        $courseId = $request->input('course_id');

        $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
        $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        $students = Student::with('course')
            ->where('status', 'active')
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->orderBy('roll_number')
            ->get();

        $recordsByStudent = Attendance::whereBetween('attendance_date', [$monthStart, $monthEnd])
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->get()
            ->groupBy('student_id');

        $filename = "attendance-report-{$month}.csv";

        return response()->streamDownload(function () use ($students, $recordsByStudent, $month) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for clean Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Month',
                'Roll Number',
                'Student Name',
                'Course',
                'Present',
                'Absent',
                'Leave',
                'Recorded Days',
                'Attendance %',
            ]);

            foreach ($students as $student) {
                $rows = $recordsByStudent->get($student->id, collect());
                $present = $rows->where('status', 'present')->count();
                $absent = $rows->where('status', 'absent')->count();
                $leave = $rows->where('status', 'leave')->count();
                $total = $rows->count();
                $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                fputcsv($handle, [
                    $month,
                    $student->roll_number,
                    $student->student_name,
                    $student->course->title ?? '',
                    $present,
                    $absent,
                    $leave,
                    $total,
                    $pct . '%',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
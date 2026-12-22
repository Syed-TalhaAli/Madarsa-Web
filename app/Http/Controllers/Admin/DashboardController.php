<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\PrayerTime;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\FeeVoucher;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status');
        $admissionsQuery = Admission::with(['course', 'student'])->latest();
        if ($statusFilter && in_array($statusFilter, ['pending', 'interview_scheduled', 'approved', 'rejected'], true)) {
            $admissionsQuery->where('status', $statusFilter);
        }

        $admissions = $admissionsQuery->paginate(15)->withQueryString();
        $prayerTimes = PrayerTime::orderBy('sort_order')->get();
        $announcements = Announcement::latest('published_at')->latest()->take(10)->get();
        $courses = Course::latest()->get();
        $currentMonth = now()->format('Y-m');

        $stats = [
            'total_admissions' => Admission::count(),
            'pending' => Admission::where('status', 'pending')->count(),
            'approved' => Admission::where('status', 'approved')->count(),
            'active_courses' => Course::where('is_active', true)->count(),
            'enrolled_students' => Student::where('status', 'active')->count(),
            'monthly_collected' => FeeVoucher::where('billing_month', $currentMonth)->where('status', 'paid')->sum('amount'),
            'monthly_pending' => FeeVoucher::where('billing_month', $currentMonth)->where('status', 'unpaid')->sum('amount'),
        ];

        return view('dashboard', compact('admissions', 'prayerTimes', 'announcements', 'courses', 'stats', 'statusFilter'));
    }

    public function updateAdmission(Request $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,interview_scheduled,approved,rejected'],
            'admin_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $admission->update($validated);

        if ($admission->status === 'approved' && ! $admission->student()->exists()) {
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

            return back()->with('success', "Application {$admission->application_number} approved & student enrolled (Roll #{$student->roll_number})!");
        }

        return back()->with('success', "Application {$admission->application_number} updated.");
    }

    public function updatePrayerTimes(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'prayers' => ['required', 'array'],
            'prayers.*.adhan_time' => ['nullable', 'string', 'max:20'],
            'prayers.*.jamaat_time' => ['required', 'string', 'max:20'],
        ]);

        foreach ($validated['prayers'] as $id => $times) {
            PrayerTime::where('id', $id)->update([
                'adhan_time' => $times['adhan_time'] ?? null,
                'jamaat_time' => $times['jamaat_time'],
            ]);
        }

        return back()->with('success', 'Jamaat timings updated successfully.');
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => now()->toDateString(),
        ]);

        return back()->with('success', 'Announcement published.');
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ur' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'duration' => ['nullable', 'string', 'max:100'],
            'timing' => ['nullable', 'string', 'max:100'],
            'age_group' => ['nullable', 'string', 'max:100'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(4);
        $validated['is_active'] = true;

        Course::create($validated);

        return back()->with('success', 'New course added successfully.');
    }

    public function toggleCourse(Course $course): RedirectResponse
    {
        $course->update(['is_active' => ! $course->is_active]);

        return back()->with('success', "Course '{$course->title}' status updated.");
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function create(): View
    {
        $courses = Course::where('is_active', true)->get();

        return view('admissions.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'student_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female'],
            'b_form_or_cnic' => ['nullable', 'string', 'max:50'],
            'previous_education' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_cnic' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'student_photo' => ['nullable', 'image', 'max:2048'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        if ($request->hasFile('student_photo')) {
            $validated['student_photo'] = $request->file('student_photo')
                ->store('admissions/photos', 'public');
        }

        if ($request->hasFile('document')) {
            $validated['document_path'] = $request->file('document')
                ->store('admissions/documents', 'public');
        }

        unset($validated['document']);

        $admission = Admission::create($validated);

        return redirect()
            ->route('admissions.status', ['application_number' => $admission->application_number])
            ->with('success', 'Admission submitted! Save your Application Number: ' . $admission->application_number);
    }

    public function status(Request $request): View
    {
        $applicationNumber = strtoupper(trim((string) $request->input('application_number', '')));
        $admission = null;

        if ($applicationNumber !== '') {
            $admission = Admission::with('course')
                ->where('application_number', $applicationNumber)
                ->first();
        }

        return view('admissions.status', compact('admission', 'applicationNumber'));
    }

    public function lookupStatus(Request $request): View
{
    $validated = $request->validate([
        'application_number' => ['required', 'string', 'max:50'],
        'guardian_cnic' => ['required', 'string', 'max:50'],
    ]);

    $applicationNumber = strtoupper(trim($validated['application_number']));
    $guardianCnic = trim($validated['guardian_cnic']);

    $admission = Admission::with('course')
        ->whereRaw('UPPER(application_number) = ?', [$applicationNumber])
        ->where('guardian_cnic', $guardianCnic)
        ->first();

    if (! $admission) {
        return view('admissions.status')
            ->withErrors([
                'application_number' => 'No admission record matched that application number and guardian CNIC.',
            ]);
    }

    return view('admissions.status', compact('admission'));
}
}
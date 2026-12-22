<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'title_ur' => ['nullable', 'string', 'max:150'],
            'age_group' => ['nullable', 'string', 'max:100'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
            'timing' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $course->update($validated);

        return redirect()
            ->route('dashboard', ['#courses-section'])
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        try {
            $course->delete();
        } catch (QueryException) {
            return redirect()
                ->route('dashboard', ['#courses-section'])
                ->with('error', 'Cannot delete this course because students or admissions are linked to it. Hide it instead.');
        }

        return redirect()
            ->route('dashboard', ['#courses-section'])
            ->with('success', 'Course deleted successfully.');
    }
}
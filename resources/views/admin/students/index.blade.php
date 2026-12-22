<x-admin-layout
    title="Enrolled Students"
    headerTitle="Enrolled Students Directory"
    headerSubtitle="Manage active, graduated, and withdrawn students">

    <x-slot name="headerActions">
        <a href="{{ route('dashboard') }}" class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-700">
            &larr; Dashboard
        </a>
    </x-slot>

    <div class="neu-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-base font-bold text-slate-900">Active &amp; Past Students</h2>

            <form method="GET" action="{{ route('admin.students.index') }}" class="flex items-center gap-2">
                <select name="course_id" onchange="this.form.submit()" class="neu-inset px-3.5 py-2 text-xs text-slate-800">
                    <option value="">All Courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-300/40 text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Roll #</th>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Guardian &amp; Contact</th>
                        <th class="px-4 py-3 text-left">Course</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300/30">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-4 py-3.5 font-mono font-semibold text-slate-900">
                                {{ $student->roll_number }}
                                <div class="text-xs font-sans font-normal text-slate-500">
                                    Joined: {{ $student->enrolled_at->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $student->student_name }}</div>
                                <div class="text-xs text-slate-500">{{ ucfirst($student->gender) }} &bull; DOB: {{ $student->date_of_birth->format('Y-m-d') }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div class="font-medium text-slate-900">{{ $student->guardian_name }}</div>
                                <div>{{ $student->phone }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $student->course->title ?? '—' }}</td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('admin.students.status', $student) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="neu-inset px-3 py-1.5 text-xs text-slate-800">
                                        @foreach (['active' => 'Active', 'graduated' => 'Graduated', 'withdrawn' => 'Withdrawn'] as $val => $label)
                                            <option value="{{ $val }}" @selected($student->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="neu-btn-primary px-3.5 py-1.5 text-xs font-semibold">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                No students enrolled yet. Approve an admission application on the dashboard to auto-enroll.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $students->links() }}</div>
    </div>
</x-admin-layout>
<x-admin-layout
    title="Attendance"
    headerTitle="Attendance Management"
    headerSubtitle="Mark daily attendance, review monthly records, and export CSV reports">

    <x-slot name="headerActions">
        <a href="{{ route('admin.attendance.export', ['month' => $month, 'course_id' => $courseId]) }}"
           class="neu-btn-primary px-4 py-2 text-xs font-semibold">
            Download CSV
        </a>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Present ({{ $date }})</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700">{{ $summary['present'] }}</div>
        </div>
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Absent ({{ $date }})</div>
            <div class="mt-2 text-2xl font-bold text-red-700">{{ $summary['absent'] }}</div>
        </div>
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Leave ({{ $date }})</div>
            <div class="mt-2 text-2xl font-bold text-amber-700">{{ $summary['leave'] }}</div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="neu-card p-5">
        <form method="GET" action="{{ route('admin.attendance.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="date" class="block text-xs font-semibold text-slate-600 mb-1">Daily Date</label>
                <input type="date" id="date" name="date" value="{{ $date }}" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            </div>

            <div>
                <label for="month" class="block text-xs font-semibold text-slate-600 mb-1">Record Month</label>
                <input type="month" id="month" name="month" value="{{ $month }}" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            </div>

            <div>
                <label for="course_id" class="block text-xs font-semibold text-slate-600 mb-1">Course Filter</label>
                <select id="course_id" name="course_id" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
                    <option value="">All Active Courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="neu-raised-sm px-4 py-2.5 text-xs font-semibold text-slate-800">
                Apply Filters
            </button>
        </form>
    </div>

    <div x-data="{ tab: 'mark' }" class="space-y-6">
        {{-- Mode Switcher --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex gap-2">
                <button type="button" @click="tab = 'mark'"
                        :class="tab === 'mark' ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600'"
                        class="px-4 py-2 text-xs font-semibold">
                    Mark Daily Attendance
                </button>
                <button type="button" @click="tab = 'record'"
                        :class="tab === 'record' ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600'"
                        class="px-4 py-2 text-xs font-semibold">
                    Monthly Record ({{ $month }})
                </button>
            </div>

            <a href="{{ route('admin.attendance.export', ['month' => $month, 'course_id' => $courseId]) }}"
               class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-700">
                Export {{ $month }} CSV
            </a>
        </div>

        {{-- Tab 1: Mark Daily --}}
        <div x-show="tab === 'mark'" class="neu-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Daily Sheet — {{ $date }}</h2>

            <form method="POST" action="{{ route('admin.attendance.store') }}">
                @csrf
                <input type="hidden" name="attendance_date" value="{{ $date }}">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-300/40 text-sm">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Roll #</th>
                                <th class="px-4 py-3 text-left">Student Name</th>
                                <th class="px-4 py-3 text-left">Course</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-300/30">
                            @forelse ($students as $index => $student)
                                @php
                                    $record = $existingRecords->get($student->id);
                                    $currentStatus = $record->status ?? 'present';
                                @endphp
                                <tr>
                                    <td class="px-4 py-3.5 font-mono font-semibold text-slate-900">
                                        {{ $student->roll_number }}
                                        <input type="hidden" name="records[{{ $index }}][student_id]" value="{{ $student->id }}">
                                        <input type="hidden" name="records[{{ $index }}][course_id]" value="{{ $student->course_id }}">
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $student->student_name }}</td>
                                    <td class="px-4 py-3.5 text-slate-700">{{ $student->course->title ?? '—' }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-4 text-xs font-medium">
                                            <label class="inline-flex items-center gap-1.5 text-emerald-700">
                                                <input type="radio" name="records[{{ $index }}][status]" value="present" @checked($currentStatus === 'present')>
                                                Present
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 text-red-700">
                                                <input type="radio" name="records[{{ $index }}][status]" value="absent" @checked($currentStatus === 'absent')>
                                                Absent
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 text-amber-700">
                                                <input type="radio" name="records[{{ $index }}][status]" value="leave" @checked($currentStatus === 'leave')>
                                                Leave
                                            </label>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <input type="text" name="records[{{ $index }}][remarks]" value="{{ $record->remarks ?? '' }}" placeholder="Optional note..." class="neu-inset px-3 py-1.5 text-xs w-full max-w-xs text-slate-800">
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No active students found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($students->isNotEmpty())
                    <div class="mt-5">
                        <button type="submit" class="neu-btn-primary px-5 py-2.5 text-sm font-semibold">
                            Save Attendance for {{ $date }}
                        </button>
                    </div>
                @endif
            </form>
        </div>

        {{-- Tab 2: Monthly Record --}}
        <div x-show="tab === 'record'" style="display: none;" class="neu-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Monthly Record — {{ $month }}</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-300/40 text-sm">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Roll #</th>
                            <th class="px-4 py-3 text-left">Student</th>
                            <th class="px-4 py-3 text-left">Course</th>
                            <th class="px-4 py-3 text-center">Present</th>
                            <th class="px-4 py-3 text-center">Absent</th>
                            <th class="px-4 py-3 text-center">Leave</th>
                            <th class="px-4 py-3 text-left">Attendance %</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-300/30">
                        @forelse ($monthlyReport as $row)
                            <tr>
                                <td class="px-4 py-3.5 font-mono font-semibold text-slate-900">{{ $row['student']->roll_number }}</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $row['student']->student_name }}</td>
                                <td class="px-4 py-3.5 text-slate-700">{{ $row['student']->course->title ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-center font-semibold text-emerald-700">{{ $row['present'] }}</td>
                                <td class="px-4 py-3.5 text-center font-semibold text-red-700">{{ $row['absent'] }}</td>
                                <td class="px-4 py-3.5 text-center font-semibold text-amber-700">{{ $row['leave'] }}</td>
                                <td class="px-4 py-3.5 w-48">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-2.5 neu-inset overflow-hidden">
                                            <div class="h-full bg-green-600 rounded-full" style="width: {{ $row['percentage'] }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-800 w-11 text-right">{{ $row['percentage'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No attendance records for {{ $month }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
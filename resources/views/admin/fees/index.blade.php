<x-admin-layout
    title="Fee Vouchers"
    headerTitle="Monthly Fee Vouchers"
    headerSubtitle="Generate monthly challans and track paid vs. unpaid fees">

    <x-slot name="headerActions">
        <a href="{{ route('admin.students.index') }}" class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-700">
            Enrolled Students
        </a>
    </x-slot>

    {{-- Monthly Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Total Billed ({{ $billingMonth }})</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($summary['total_amount'], 0) }}</div>
        </div>
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Collected (Paid)</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($summary['collected_amount'], 0) }}</div>
        </div>
        <div class="neu-card p-5">
            <div class="text-xs font-medium text-slate-500">Pending (Unpaid)</div>
            <div class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($summary['pending_amount'], 0) }}</div>
        </div>
    </div>

    {{-- Generate Vouchers --}}
    <div class="neu-card p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Generate Monthly Fee Vouchers</h2>
        <form method="POST" action="{{ route('admin.fees.generate') }}" class="flex flex-wrap items-end gap-4">
            @csrf
            <div>
                <label for="gen_month" class="block text-xs font-semibold text-slate-600 mb-1">Billing Month *</label>
                <input type="month" id="gen_month" name="billing_month" value="{{ $billingMonth }}" required class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            </div>

            <div>
                <label for="due_date" class="block text-xs font-semibold text-slate-600 mb-1">Due Date *</label>
                <input type="date" id="due_date" name="due_date" value="{{ now()->endOfMonth()->toDateString() }}" required class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            </div>

            <div>
                <label for="gen_course" class="block text-xs font-semibold text-slate-600 mb-1">Course (Optional)</label>
                <select id="gen_course" name="course_id" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
                    <option value="">All Active Students</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="neu-btn-primary px-5 py-2.5 text-xs font-semibold">
                Generate Vouchers
            </button>
        </form>
    </div>

    {{-- Filter & Table --}}
    <div class="neu-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-base font-bold text-slate-900">Vouchers for {{ $billingMonth }}</h2>

            <form method="GET" action="{{ route('admin.fees.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="month" name="billing_month" value="{{ $billingMonth }}" class="neu-inset px-3 py-2 text-xs text-slate-800">
                <select name="course_id" class="neu-inset px-3 py-2 text-xs text-slate-800">
                    <option value="">All Courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
                <select name="status" class="neu-inset px-3 py-2 text-xs text-slate-800">
                    <option value="">All Statuses</option>
                    <option value="unpaid" @selected($statusFilter === 'unpaid')>Unpaid</option>
                    <option value="paid" @selected($statusFilter === 'paid')>Paid</option>
                </select>
                <button type="submit" class="neu-raised-sm px-3.5 py-2 text-xs font-semibold text-slate-800">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-300/40 text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Voucher #</th>
                        <th class="px-4 py-3 text-left">Student &amp; Roll #</th>
                        <th class="px-4 py-3 text-left">Course</th>
                        <th class="px-4 py-3 text-left">Amount &amp; Due</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300/30">
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td class="px-4 py-3.5 font-mono font-semibold text-slate-900">{{ $voucher->voucher_number }}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $voucher->student->student_name ?? '—' }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $voucher->student->roll_number ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $voucher->course->title ?? '—' }}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ number_format($voucher->amount, 0) }}</div>
                                <div class="text-xs text-slate-500">Due: {{ $voucher->due_date->format('M d, Y') }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($voucher->status === 'paid')
                                    <span class="neu-inset px-3 py-1 text-xs font-semibold text-emerald-700">Paid</span>
                                    @if ($voucher->paid_at)
                                        <div class="text-[11px] text-slate-500 mt-1">{{ $voucher->paid_at->format('M d, Y') }}</div>
                                    @endif
                                @else
                                    <span class="neu-inset px-3 py-1 text-xs font-semibold text-amber-700">Unpaid</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($voucher->status === 'unpaid')
                                    <form method="POST" action="{{ route('admin.fees.paid', $voucher) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="neu-btn-primary px-3.5 py-1.5 text-xs font-semibold">Mark Paid</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.fees.unpaid', $voucher) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="neu-raised-sm px-3.5 py-1.5 text-xs font-semibold text-slate-700">Mark Unpaid</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                No fee vouchers found for {{ $billingMonth }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $vouchers->links() }}</div>
    </div>
</x-admin-layout>
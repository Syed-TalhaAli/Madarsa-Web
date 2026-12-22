<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FeeVoucher;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeVoucherController extends Controller
{
    public function index(Request $request): View
    {
        $billingMonth = $request->input('billing_month', now()->format('Y-m'));
        $statusFilter = $request->input('status');
        $courseId = $request->input('course_id');

        $courses = Course::where('is_active', true)->get();

        $query = FeeVoucher::with(['student', 'course'])
            ->where('billing_month', $billingMonth)
            ->latest();

        if ($statusFilter && in_array($statusFilter, ['unpaid', 'paid'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $vouchers = $query->paginate(20)->withQueryString();

        $monthVouchers = FeeVoucher::where('billing_month', $billingMonth)->get();
        $summary = [
            'total_amount' => $monthVouchers->sum('amount'),
            'collected_amount' => $monthVouchers->where('status', 'paid')->sum('amount'),
            'pending_amount' => $monthVouchers->where('status', 'unpaid')->sum('amount'),
        ];

        return view('admin.fees.index', compact(
            'vouchers',
            'courses',
            'billingMonth',
            'statusFilter',
            'courseId',
            'summary'
        ));
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_month' => ['required', 'date_format:Y-m'],
            'due_date' => ['required', 'date'],
            'course_id' => ['nullable', 'exists:courses,id'],
        ]);

        $students = Student::with('course')
            ->where('status', 'active')
            ->when($validated['course_id'] ?? null, fn ($q, $cid) => $q->where('course_id', $cid))
            ->get();

        $createdCount = 0;

        foreach ($students as $student) {
            $exists = FeeVoucher::where('student_id', $student->id)
                ->where('billing_month', $validated['billing_month'])
                ->exists();

            if (! $exists) {
                FeeVoucher::create([
                    'student_id' => $student->id,
                    'course_id' => $student->course_id,
                    'billing_month' => $validated['billing_month'],
                    'amount' => $student->course->monthly_fee ?? 0,
                    'due_date' => Carbon::parse($validated['due_date'])->toDateString(),
                    'status' => 'unpaid',
                ]);
                $createdCount++;
            }
        }

        return redirect()
            ->route('admin.fees.index', ['billing_month' => $validated['billing_month']])
            ->with('success', "Generated {$createdCount} new fee voucher(s) for {$validated['billing_month']}.");
    }

    public function markPaid(FeeVoucher $voucher): RedirectResponse
    {
        $voucher->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', "Voucher {$voucher->voucher_number} marked as Paid.");
    }

    public function markUnpaid(FeeVoucher $voucher): RedirectResponse
    {
        $voucher->update([
            'status' => 'unpaid',
            'paid_at' => null,
        ]);

        return back()->with('success', "Voucher {$voucher->voucher_number} marked as Unpaid.");
    }
}
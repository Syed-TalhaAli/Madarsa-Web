<x-public-layout :title="$isUrdu ? 'درخواست کا اسٹیٹس' : 'Track Admission Status'" :isUrdu="$isUrdu">
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="neu-card p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900">
                {{ $isUrdu ? 'داخلہ درخواست کا اسٹیٹس معلوم کریں' : 'Track Admission Status' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                {{ $isUrdu ? 'درخواست نمبر (مثلاً ADM-2026-0001) اور سرپرست کا شناختی کارڈ درج کریں۔' : 'Enter your application number (e.g. ADM-2026-0001) and guardian CNIC.' }}
            </p>

            <form method="POST" action="{{ route('admissions.status.lookup') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @csrf
                <input type="text" name="application_number" value="{{ old('application_number', $admission->application_number ?? '') }}"
                       placeholder="{{ $isUrdu ? 'درخواست نمبر' : 'Application Number' }}" required
                       class="neu-inset px-3.5 py-2.5 text-sm text-slate-800">
                <input type="text" name="guardian_cnic" value="{{ old('guardian_cnic', $admission->guardian_cnic ?? '') }}"
                       placeholder="{{ $isUrdu ? 'سرپرست کا شناختی کارڈ' : 'Guardian CNIC' }}" required
                       class="neu-inset px-3.5 py-2.5 text-sm text-slate-800">
                <div class="sm:col-span-2">
                    <button type="submit" class="neu-btn-primary px-5 py-2.5 text-sm font-semibold">
                        {{ $isUrdu ? 'اسٹیٹس چیک کریں' : 'Check Status' }}
                    </button>
                </div>
            </form>
        </div>

        @isset($admission)
            <div class="neu-card p-6 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="font-mono text-sm font-bold text-slate-900">{{ $admission->application_number }}</div>
                    <span class="neu-inset px-3 py-1 text-xs font-semibold text-green-700">
                        {{ ucfirst(str_replace('_', ' ', $admission->status)) }}
                    </span>
                </div>
                <div class="text-sm text-slate-700">
                    <strong>{{ $isUrdu ? 'طالب علم:' : 'Student:' }}</strong> {{ $admission->student_name }}
                </div>
                <div class="text-sm text-slate-700">
                    <strong>{{ $isUrdu ? 'کورس:' : 'Course:' }}</strong> {{ $admission->course->title ?? '—' }}
                </div>
                @if ($admission->admin_remarks)
                    <div class="neu-inset p-3.5 text-xs text-slate-700">
                        <strong>{{ $isUrdu ? 'دفتر کے ریمارکس:' : 'Office Remarks:' }}</strong> {{ $admission->admin_remarks }}
                    </div>
                @endif
            </div>
        @endisset
    </div>
</x-public-layout>
<x-admin-layout
    :title="$isUrdu ? 'جائزہ' : 'Overview'"
    :headerTitle="($isUrdu ? 'خوش آمدید، ' : 'Good morning, ') . explode(' ', Auth::user()->name)[0]"
    :headerSubtitle="($isUrdu ? 'مدرسہ ڈیش بورڈ — ' : 'Madarsa operations overview — ') . now()->format('F d, Y')">

    <x-slot name="headerActions">
        <a href="{{ route('admin.fees.index', ['lang' => $isUrdu ? 'ur' : 'en']) }}"
           class="neu-btn-primary px-4 py-2 text-xs font-semibold whitespace-nowrap">
            {{ $isUrdu ? 'فیس واؤچرز' : 'Fee Vouchers' }}
        </a>
    </x-slot>

    {{-- Top KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="neu-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">{{ $isUrdu ? 'کل داخلہ درخواستیں' : 'Total Admissions' }}</span>
                <span class="neu-inset px-2.5 py-0.5 text-[11px] font-semibold text-green-700">{{ $isUrdu ? 'مجموعی' : 'All time' }}</span>
            </div>
            <div class="mt-2.5 text-2xl font-bold text-slate-900 tabular-nums">{{ $stats['total_admissions'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['pending'] }} {{ $isUrdu ? 'زیرِ غور' : 'pending review' }}</div>
        </div>

        <div class="neu-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">{{ $isUrdu ? 'فعال طلبہ' : 'Active Students' }}</span>
                <span class="neu-inset px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $isUrdu ? 'داخل شدہ' : 'Enrolled' }}</span>
            </div>
            <div class="mt-2.5 text-2xl font-bold text-slate-900 tabular-nums">{{ $stats['enrolled_students'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['active_courses'] }} {{ $isUrdu ? 'فعال کورسز' : 'active courses' }}</div>
        </div>

        <div class="neu-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">{{ $isUrdu ? 'وصول شدہ فیس' : 'Fee Collected' }} ({{ now()->format('M') }})</span>
                <span class="neu-inset px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $isUrdu ? 'ادا شدہ' : 'Paid' }}</span>
            </div>
            <div class="mt-2.5 text-2xl font-bold text-emerald-700 tabular-nums">{{ number_format($stats['monthly_collected'], 0) }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $isUrdu ? 'موجودہ مہینہ' : 'Current billing month' }}</div>
        </div>

        <div class="neu-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">{{ $isUrdu ? 'بقایا فیس' : 'Fee Pending' }} ({{ now()->format('M') }})</span>
                <span class="neu-inset px-2.5 py-0.5 text-[11px] font-semibold text-amber-700">{{ $isUrdu ? 'واجب الادا' : 'Unpaid' }}</span>
            </div>
            <div class="mt-2.5 text-2xl font-bold text-amber-700 tabular-nums">{{ number_format($stats['monthly_pending'], 0) }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['approved'] }} {{ $isUrdu ? 'منظور شدہ' : 'approved' }}</div>
        </div>
    </div>

    {{-- Admissions Table --}}
    <div class="neu-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $isUrdu ? 'داخلہ درخواستیں' : 'Admission Applications' }}</h2>
                <p class="text-xs text-slate-500">{{ $isUrdu ? 'درخواست منظور کرنے پر طالب علم خودکار داخل ہو جاتا ہے۔' : 'Approving an application automatically enrolls the student.' }}</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-medium">
                @foreach ([
                    '' => $isUrdu ? 'سب' : 'All',
                    'pending' => $isUrdu ? 'زیرِ غور' : 'Pending',
                    'interview_scheduled' => $isUrdu ? 'انٹرویو' : 'Interview',
                    'approved' => $isUrdu ? 'منظور' : 'Approved',
                    'rejected' => $isUrdu ? 'مسترد' : 'Rejected',
                ] as $key => $label)
                    <a href="{{ route('dashboard', array_filter(['status' => $key, 'lang' => $isUrdu ? 'ur' : null])) }}"
                       class="px-3.5 py-1.5 whitespace-nowrap {{ ($statusFilter ?? '') === $key ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-300/40 text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start whitespace-nowrap">{{ $isUrdu ? 'درخواست #' : 'ID #' }}</th>
                        <th class="px-4 py-3 text-start whitespace-nowrap">{{ $isUrdu ? 'طالب علم و سرپرست' : 'Student & Guardian' }}</th>
                        <th class="px-4 py-3 text-start whitespace-nowrap">{{ $isUrdu ? 'کورس' : 'Course' }}</th>
                        <th class="px-4 py-3 text-start whitespace-nowrap">{{ $isUrdu ? 'فائلز' : 'Files' }}</th>
                        <th class="px-4 py-3 text-start whitespace-nowrap">{{ $isUrdu ? 'جائزہ' : 'Review' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300/30">
                    @forelse ($admissions as $admission)
                        <tr class="hover:bg-white/25 transition">
                            <td class="px-4 py-4 font-mono font-semibold text-slate-900 align-middle whitespace-nowrap">
                                {{ $admission->application_number }}
                                <div class="text-xs font-sans font-normal text-slate-500">
                                    {{ $admission->created_at->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $admission->student_name }}</div>
                                <div class="text-xs text-slate-500 leading-snug">{{ $admission->guardian_name }} ({{ $admission->phone }})</div>
                            </td>
                            <td class="px-4 py-4 align-middle text-slate-700 whitespace-nowrap">
                                {{ $isUrdu && ($admission->course->title_ur ?? null) ? $admission->course->title_ur : ($admission->course->title ?? '—') }}
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap text-xs">
                                @if ($admission->student_photo)
                                    <div><a href="{{ asset('storage/' . $admission->student_photo) }}" target="_blank" class="text-green-700 hover:underline">{{ $isUrdu ? 'تصویر' : 'Photo' }}</a></div>
                                @endif
                                @if ($admission->document_path)
                                    <div><a href="{{ asset('storage/' . $admission->document_path) }}" target="_blank" class="text-green-700 hover:underline">{{ $isUrdu ? 'دستاویز' : 'Document' }}</a></div>
                                @endif
                                @if (! $admission->student_photo && ! $admission->document_path)
                                    <span class="text-slate-400">{{ $isUrdu ? 'کوئی نہیں' : 'None' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-middle">
                                <div class="space-y-2 min-w-[440px]">
                                    <form action="{{ route('admin.admissions.update', $admission) }}" method="POST" class="flex items-center gap-3">
                                        @csrf
                                        @method('PATCH')

                                        <div class="relative shrink-0 w-44">
                                            <select name="status"
                                                    style="background-image: none;"
                                                    class="neu-inset w-full appearance-none bg-transparent px-4 py-2 text-xs font-medium text-slate-800 cursor-pointer">
                                                @foreach ([
                                                    'pending' => $isUrdu ? 'زیرِ غور' : 'Pending',
                                                    'interview_scheduled' => $isUrdu ? 'انٹرویو' : 'Interview',
                                                    'approved' => $isUrdu ? 'منظور' : 'Approved',
                                                    'rejected' => $isUrdu ? 'مسترد' : 'Rejected',
                                                ] as $val => $text)
                                                    <option value="{{ $val }}" @selected($admission->status === $val)>{{ $text }}</option>
                                                @endforeach
                                            </select>
                                            <span class="pointer-events-none absolute inset-y-0 {{ $isUrdu ? 'left-3.5' : 'right-3.5' }} flex items-center text-[10px] text-slate-500">▾</span>
                                        </div>

                                        <input type="text"
                                               name="admin_remarks"
                                               value="{{ $admission->admin_remarks }}"
                                               placeholder="{{ $isUrdu ? 'ریمارکس...' : 'Remarks...' }}"
                                               class="neu-inset flex-1 min-w-[190px] px-4 py-2 text-xs text-slate-800 placeholder:text-slate-400">

                                        <button type="submit" class="neu-btn-primary px-4 py-2 text-xs font-semibold shrink-0 whitespace-nowrap">
                                            {{ $isUrdu ? 'محفوظ کریں' : 'Save' }}
                                        </button>
                                    </form>

                                    @if ($admission->student)
                                        <span class="neu-inset inline-block px-3 py-1 text-[11px] font-semibold text-emerald-700">
                                            {{ $isUrdu ? 'داخل شدہ' : 'Enrolled' }} ({{ $admission->student->roll_number }})
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                {{ $isUrdu ? 'کوئی درخواست نہیں ملی۔' : 'No applications found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $admissions->links() }}</div>
    </div>

    {{-- Course Management --}}
    <div id="courses-section" class="neu-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $isUrdu ? 'تعلیمی کورسز کا انتظام' : 'Manage Academic Courses' }}</h2>
                <p class="text-xs text-slate-500">{{ $isUrdu ? 'نئے کورسز شامل کریں، ترمیم کریں، فعال/غیر فعال کریں یا حذف کریں۔' : 'Add new programs, edit details inline, toggle visibility, or remove unused courses.' }}</p>
            </div>
            <span class="neu-inset px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $courses->count() }} {{ $isUrdu ? 'کل' : 'Total' }}
            </span>
        </div>

        <form action="{{ route('admin.courses.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6 pb-6 border-b border-slate-300/40">
            @csrf
            <input type="text" name="title" placeholder="{{ $isUrdu ? 'کورس کا نام (انگریزی) *' : 'Course Title (English) *' }}" required class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="text" name="title_ur" placeholder="{{ $isUrdu ? 'اردو نام (اختیاری)' : 'Urdu Title (اختیاری)' }}" dir="rtl" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="text" name="age_group" placeholder="{{ $isUrdu ? 'عمر کی حد (مثلاً 7 - 14 سال)' : 'Age Group (e.g. 7 - 14 Years)' }}" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="number" name="monthly_fee" step="0.01" min="0" placeholder="{{ $isUrdu ? 'ماہانہ فیس *' : 'Monthly Fee *' }}" required class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="text" name="timing" placeholder="{{ $isUrdu ? 'اوقات (مثلاً صبح)' : 'Timing (e.g. Morning)' }}" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="text" name="duration" placeholder="{{ $isUrdu ? 'دورانیہ (مثلاً 3 سال)' : 'Duration (e.g. 3 Years)' }}" class="neu-inset px-3.5 py-2 text-sm text-slate-800">
            <input type="text" name="description" placeholder="{{ $isUrdu ? 'مختصر تفصیل *' : 'Short description *' }}" required class="sm:col-span-2 neu-inset px-3.5 py-2 text-sm text-slate-800">
            <div class="sm:col-span-2 lg:col-span-4">
                <button type="submit" class="neu-btn-primary px-4 py-2 text-xs font-semibold">
                    {{ $isUrdu ? '+ کورس شامل کریں' : '+ Add Course' }}
                </button>
            </div>
        </form>

        <div class="space-y-3 text-sm">
            @forelse ($courses as $course)
                <div x-data="{ editing: false }" class="neu-inset p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $course->title }}</span>
                                @if ($course->title_ur)
                                    <span class="text-green-700 font-semibold" dir="rtl">{{ $course->title_ur }}</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 mt-1">
                                {{ $isUrdu ? 'فیس:' : 'Fee:' }} <strong class="text-slate-700">{{ number_format($course->monthly_fee, 0) }}</strong>
                                &bull; {{ $course->timing ?? ($isUrdu ? 'لچکدار' : 'Flexible') }}
                                @if ($course->duration) &bull; {{ $course->duration }} @endif
                                @if ($course->age_group) &bull; {{ $course->age_group }} @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <span class="neu-inset px-3 py-1.5 text-xs font-semibold {{ $course->is_active ? 'text-emerald-700' : 'text-slate-500' }}">
                                {{ $course->is_active ? ($isUrdu ? 'فعال' : 'Active') : ($isUrdu ? 'غیر فعال' : 'Hidden') }}
                            </span>

                            <form action="{{ route('admin.courses.toggle', $course) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="neu-raised-sm px-3.5 py-1.5 text-xs font-semibold {{ $course->is_active ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ $course->is_active ? ($isUrdu ? 'غیر فعال کریں' : 'Inactive') : ($isUrdu ? 'فعال کریں' : 'Activate') }}
                                </button>
                            </form>

                            <button type="button"
                                    @click="editing = !editing"
                                    class="neu-raised-sm px-3.5 py-1.5 text-xs font-semibold text-green-700">
                                <span x-show="!editing">{{ $isUrdu ? 'ترمیم' : 'Edit' }}</span>
                                <span x-show="editing" style="display: none;">{{ $isUrdu ? 'منسوخ' : 'Cancel' }}</span>
                            </button>

                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                  onsubmit="return confirm('{{ $isUrdu ? 'کیا آپ واقعی یہ کورس حذف کرنا چاہتے ہیں؟' : 'Are you sure you want to delete ' . addslashes($course->title) . '?' }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="neu-raised-sm px-3.5 py-1.5 text-xs font-semibold text-red-700">
                                    {{ $isUrdu ? 'حذف کریں' : 'Delete' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <form x-show="editing"
                          style="display: none;"
                          action="{{ route('admin.courses.update', $course) }}"
                          method="POST"
                          class="pt-3 border-t border-slate-300/40 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @csrf
                        @method('PUT')

                        <input type="text" name="title" value="{{ old('title', $course->title) }}" required class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="text" name="title_ur" value="{{ old('title_ur', $course->title_ur) }}" dir="rtl" class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="text" name="age_group" value="{{ old('age_group', $course->age_group) }}" class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="number" name="monthly_fee" step="0.01" min="0" value="{{ old('monthly_fee', $course->monthly_fee) }}" required class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="text" name="timing" value="{{ old('timing', $course->timing) }}" class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="text" name="duration" value="{{ old('duration', $course->duration) }}" class="neu-inset px-3 py-2 text-xs text-slate-800">
                        <input type="text" name="description" value="{{ old('description', $course->description) }}" required class="sm:col-span-2 neu-inset px-3 py-2 text-xs text-slate-800">

                        <div class="sm:col-span-2 lg:col-span-4 flex items-center gap-2">
                            <button type="submit" class="neu-btn-primary px-4 py-2 text-xs font-semibold">
                                {{ $isUrdu ? 'کورس اپ ڈیٹ کریں' : 'Update Course' }}
                            </button>
                            <button type="button" @click="editing = false" class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-600">
                                {{ $isUrdu ? 'بند کریں' : 'Close' }}
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="neu-inset p-6 text-center text-slate-500 text-xs">{{ $isUrdu ? 'ابھی کوئی کورس موجود نہیں۔' : 'No courses added yet.' }}</div>
            @endforelse
        </div>
    </div>

    {{-- Bottom Grid: Jamaat Timings & Announcements --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div id="timings-section" class="neu-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">{{ $isUrdu ? 'اوقاتِ نماز اپ ڈیٹ کریں' : 'Update Jamaat Timings' }}</h2>
            <form action="{{ route('admin.prayers.update') }}" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                @foreach ($prayerTimes as $prayer)
                    <div class="grid grid-cols-3 gap-2.5 items-center text-sm">
                        <span class="font-semibold text-slate-800">{{ $isUrdu && $prayer->prayer_name_ur ? $prayer->prayer_name_ur : $prayer->prayer_name }}</span>
                        <input type="text" name="prayers[{{ $prayer->id }}][adhan_time]" value="{{ $prayer->adhan_time }}" placeholder="{{ $isUrdu ? 'اذان' : 'Adhan' }}" class="neu-inset px-3 py-1.5 text-xs text-slate-800">
                        <input type="text" name="prayers[{{ $prayer->id }}][jamaat_time]" value="{{ $prayer->jamaat_time }}" placeholder="{{ $isUrdu ? 'جماعت' : 'Jamaat' }}" required class="neu-inset px-3 py-1.5 text-xs text-slate-800">
                    </div>
                @endforeach
                <div class="pt-2">
                    <button type="submit" class="neu-btn-primary px-4 py-2 text-xs font-semibold">
                        {{ $isUrdu ? 'اوقات محفوظ کریں' : 'Update Timings' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="neu-card p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-3">{{ $isUrdu ? 'نیا اعلان شائع کریں' : 'Publish New Announcement' }}</h2>
                <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="text" name="title" placeholder="{{ $isUrdu ? 'اعلان کا عنوان' : 'Notice title' }}" required class="w-full neu-inset px-3.5 py-2 text-sm text-slate-800">
                    <textarea name="body" rows="2" placeholder="{{ $isUrdu ? 'اعلان کی تفصیل...' : 'Notice details...' }}" required class="w-full neu-inset px-3.5 py-2 text-sm text-slate-800"></textarea>
                    <button type="submit" class="neu-btn-primary px-4 py-2 text-xs font-semibold">
                        {{ $isUrdu ? 'اعلان شائع کریں' : 'Publish Notice' }}
                    </button>
                </form>
            </div>

            <div class="border-t border-slate-300/40 pt-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">{{ $isUrdu ? 'شائع شدہ اعلانات' : 'Published Notices' }}</h3>
                <ul class="divide-y divide-slate-300/30 text-sm">
                    @forelse ($announcements as $announcement)
                        <li class="py-2 flex items-center justify-between gap-2">
                            <span class="text-slate-800 font-medium">{{ $announcement->title }}</span>
                            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="neu-raised-sm px-2.5 py-1 text-xs text-red-700">
                                    {{ $isUrdu ? 'حذف' : 'Delete' }}
                                </button>
                            </form>
                        </li>
                    @empty
                        <li class="py-2 text-slate-500 text-xs">{{ $isUrdu ? 'کوئی اعلان موجود نہیں۔' : 'No notices yet.' }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-admin-layout>
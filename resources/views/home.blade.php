<x-public-layout :title="$isUrdu ? 'مدرسہ پورٹل — صفحہ اول' : 'Madarsa Portal — Home'" :isUrdu="$isUrdu">
    @php $q = ['lang' => $isUrdu ? 'ur' : 'en']; @endphp

    <section class="neu-card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2.5 max-w-2xl">
                <span class="neu-inset inline-block px-3 py-1 text-xs font-semibold text-green-700">
                    {{ $isUrdu ? 'نئے داخلے جاری ہیں' : 'Admissions Open • 2026–27' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-bold text-slate-900">
                    {{ $isUrdu ? 'قرآن، حدیث اور عصری علوم کا جامع مرکز' : 'Quranic Studies, Tarbiyah & Modern Academics' }}
                </h1>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $isUrdu
                        ? 'آن لائن داخلہ فارم جمع کروائیں، اسٹیٹس چیک کریں، جماعت کے اوقات دیکھیں اور عطیات دیں۔'
                        : 'Submit online admissions, track status, check daily Jamaat times, and support students.' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('admissions.create', $q) }}" class="neu-btn-primary px-5 py-2.5 text-sm font-semibold">
                    {{ $isUrdu ? 'داخلہ فارم بھریں' : 'Apply for Admission' }}
                </a>
                <a href="{{ route('donate', $q) }}" class="neu-raised-sm px-5 py-2.5 text-sm font-semibold text-slate-800">
                    {{ $isUrdu ? 'عطیہ دیں' : 'Donate Now' }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="neu-inset p-4">
                <div class="text-xs text-slate-500">{{ $isUrdu ? 'فعال شعبہ جات' : 'Active Programs' }}</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $courses->count() }}</div>
            </div>
            <div class="neu-inset p-4">
                <div class="text-xs text-slate-500">{{ $isUrdu ? 'روزانہ جماعتیں' : 'Daily Jamaat' }}</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $prayerTimes->count() }}</div>
            </div>
            <div class="neu-inset p-4">
                <div class="text-xs text-slate-500">{{ $isUrdu ? 'نصاب' : 'Curriculum' }}</div>
                <div class="mt-1 text-lg font-bold text-slate-900">{{ $isUrdu ? 'حفظ و نظامی' : 'Hifz & Dars' }}</div>
            </div>
            <div class="neu-inset p-4">
                <div class="text-xs text-slate-500">{{ $isUrdu ? 'زبان' : 'Portal Mode' }}</div>
                <div class="mt-1 text-lg font-bold text-green-600">{{ $isUrdu ? 'اردو RTL' : 'EN / UR' }}</div>
            </div>
        </div>
    </section>

    <section class="neu-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">{{ $isUrdu ? 'اوقاتِ نماز و جماعت' : 'Daily Jamaat Timings' }}</h2>
            <span class="text-xs text-slate-500">{{ now()->format('M d, Y') }}</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            @foreach ($prayerTimes as $prayer)
                <div class="neu-inset p-3.5">
                    <div class="text-xs font-semibold text-slate-500">{{ $isUrdu && $prayer->prayer_name_ur ? $prayer->prayer_name_ur : $prayer->prayer_name }}</div>
                    <div class="mt-1 text-base font-bold text-slate-900">{{ $prayer->jamaat_time }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 neu-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">{{ $isUrdu ? 'تعلیمی شعبہ جات' : 'Academic Programs' }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($courses as $course)
                    <div class="neu-inset p-4 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">{{ $isUrdu && $course->title_ur ? $course->title_ur : $course->title }}</h3>
                            <span class="text-xs font-semibold text-green-700 shrink-0">{{ number_format($course->monthly_fee, 0) }}</span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $course->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="neu-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">{{ $isUrdu ? 'اعلانات' : 'Announcements' }}</h2>
            <div class="space-y-3">
                @forelse ($announcements as $notice)
                    <div class="neu-inset p-3.5">
                        <div class="text-sm font-semibold text-slate-900">{{ $notice->title }}</div>
                        <p class="text-xs text-slate-600 mt-1">{{ $notice->body }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">{{ $isUrdu ? 'کوئی اعلان نہیں۔' : 'No announcements yet.' }}</p>
                @endforelse
            </div>
        </div>
    </section>
</x-public-layout>
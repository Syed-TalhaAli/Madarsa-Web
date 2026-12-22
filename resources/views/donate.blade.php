<x-public-layout :title="$isUrdu ? 'زکوٰۃ و عطیات' : 'Zakat & Donations'" :isUrdu="$isUrdu">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="neu-card p-6 sm:p-8">
            <span class="neu-inset inline-block px-3 py-1 text-xs font-semibold text-emerald-700">
                {{ $isUrdu ? 'صدقہ جاریہ' : 'Sadaqah Jariyah' }}
            </span>
            <h1 class="text-2xl font-bold text-slate-900 mt-3">
                {{ $isUrdu ? 'زکوٰۃ، صدقات اور عطیات' : 'Zakat, Sadaqah & Donations' }}
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                {{ $isUrdu
                    ? 'آپ کے تعاون سے مستحق طلبہ کی تعلیم، کتب اور رہائش کا انتظام کیا جاتا ہے۔'
                    : 'Your contributions directly support deserving students with tuition, books, and daily meals.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="neu-card p-6 space-y-2.5">
                <div class="text-xs font-semibold uppercase text-green-700">
                    {{ $isUrdu ? 'بینک ٹرانسفر' : 'Bank Account' }}
                </div>
                <div class="text-base font-bold text-slate-900">Madarsa Welfare Trust</div>
                <div class="neu-inset p-3.5 text-xs text-slate-700 space-y-1 font-mono">
                    <div>Bank: Meezan Bank Ltd.</div>
                    <div>Account #: 0102-0104567890</div>
                    <div>IBAN: PK36MEZN0001020104567890</div>
                </div>
            </div>

            <div class="neu-card p-6 space-y-2.5">
                <div class="text-xs font-semibold uppercase text-emerald-700">
                    {{ $isUrdu ? 'تصدیق و رابطہ' : 'Verification & Contact' }}
                </div>
                <div class="text-base font-bold text-slate-900">
                    {{ $isUrdu ? 'عطیہ کی رسید کے لیے رابطہ کریں' : 'Share Receipt for Confirmation' }}
                </div>
                <div class="neu-inset p-3.5 text-xs text-slate-600 leading-relaxed">
                    {{ $isUrdu
                        ? 'ٹرانسفر کے بعد واٹس ایپ یا دفتر میں رسید کا نمبر درج کروائیں۔'
                        : 'After transferring Zakat or Sadaqah, share the reference ID with the madarsa office for records.' }}
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
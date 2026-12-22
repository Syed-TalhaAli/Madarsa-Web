<x-public-layout :title="$isUrdu ? 'داخلہ فارم' : 'Admission Application'" :isUrdu="$isUrdu">
    <div class="max-w-3xl mx-auto neu-card p-6 sm:p-8 space-y-6">
        <div>
            <span class="neu-inset inline-block px-3 py-1 text-xs font-semibold text-green-700">
                {{ $isUrdu ? 'آن لائن داخلہ' : 'Online Enrollment' }}
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-3">
                {{ $isUrdu ? 'طالب علم کا داخلہ فارم' : 'Student Admission Form' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                {{ $isUrdu ? 'مطلوبہ معلومات پُر کریں؛ جمع کروانے کے بعد ٹریکنگ نمبر ملے گا۔' : 'Fill out the details below to receive an application tracking number.' }}
            </p>
        </div>

        <form method="POST" action="{{ route('admissions.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @csrf

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'شعبہ / کورس *' : 'Course *' }}</label>
                <select name="course_id" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
                    <option value="">{{ $isUrdu ? 'کورس منتخب کریں' : 'Select a course' }}</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                            {{ $isUrdu && $course->title_ur ? $course->title_ur : $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'طالب علم کا نام *' : 'Student Name *' }}</label>
                <input type="text" name="student_name" value="{{ old('student_name') }}" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'تاریخ پیدائش *' : 'Date of Birth *' }}</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'جنس *' : 'Gender *' }}</label>
                <select name="gender" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
                    <option value="male" @selected(old('gender') === 'male')>{{ $isUrdu ? 'مرد / لڑکا' : 'Male' }}</option>
                    <option value="female" @selected(old('gender') === 'female')>{{ $isUrdu ? 'خاتون / لڑکی' : 'Female' }}</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'ب فارم / شناختی کارڈ' : 'B-Form / CNIC' }}</label>
                <input type="text" name="b_form_or_cnic" value="{{ old('b_form_or_cnic') }}" class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'والد / سرپرست کا نام *' : 'Guardian Name *' }}</label>
                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'سرپرست کا شناختی کارڈ *' : 'Guardian CNIC *' }}</label>
                <input type="text" name="guardian_cnic" value="{{ old('guardian_cnic') }}" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'فون نمبر *' : 'Phone Number *' }}</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'واٹس ایپ نمبر' : 'WhatsApp Number' }}</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="w-full neu-inset px-3.5 py-2.5 text-slate-800">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'مکمل پتہ *' : 'Address *' }}</label>
                <textarea name="address" rows="2" required class="w-full neu-inset px-3.5 py-2.5 text-slate-800">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'طالب علم کی تصویر' : 'Student Photo' }}</label>
                <input type="file" name="student_photo" accept="image/*" class="w-full neu-inset px-3 py-2 text-xs text-slate-700">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $isUrdu ? 'دستاویز' : 'Supporting Document' }}</label>
                <input type="file" name="document" class="w-full neu-inset px-3 py-2 text-xs text-slate-700">
            </div>

            <div class="sm:col-span-2 pt-2">
                <button type="submit" class="neu-btn-primary px-6 py-2.5 text-sm font-semibold">
                    {{ $isUrdu ? 'درخواست جمع کروائیں' : 'Submit Application' }}
                </button>
            </div>
        </form>
    </div>
</x-public-layout>
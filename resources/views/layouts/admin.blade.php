<!DOCTYPE html>
<html lang="{{ $isUrdu ? 'ur' : 'en' }}" dir="{{ $isUrdu ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? ($isUrdu ? 'ایڈمن ڈیش بورڈ' : 'Madarsa Admin') }} — {{ $isUrdu ? 'مدرسہ پورٹل' : 'Madarsa Portal' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neu-body antialiased">
    @php $q = ['lang' => $isUrdu ? 'ur' : 'en']; @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/30 lg:hidden" style="display: none;"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '{{ $isUrdu ? 'translate-x-full' : '-translate-x-full' }}'"
               class="fixed inset-y-0 {{ $isUrdu ? 'right-0 border-l' : 'left-0 border-r' }} z-40 w-64 shrink-0 neu-body border-white/60 flex flex-col justify-between transition-transform duration-200 lg:static lg:translate-x-0">
            <div>
                <div class="h-16 px-5 border-b border-slate-300/40 flex items-center justify-between">
                    <a href="{{ route('dashboard', $q) }}" class="flex items-center gap-2.5">
                        <div class="h-9 w-9 shrink-0 neu-btn-primary flex items-center justify-center font-bold text-sm">M</div>
                        <div>
                            <div class="text-sm font-bold text-slate-900 leading-tight">{{ $isUrdu ? 'مدرسہ پورٹل' : 'Madarsa Portal' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $isUrdu ? 'ایڈمن پینل' : 'Soft UI Admin' }}</div>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden neu-raised-sm px-2.5 py-1 text-xs text-slate-600">✕</button>
                </div>

                <nav class="p-3 space-y-1.5 text-sm font-medium">
                    <div class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        {{ $isUrdu ? 'مینو' : 'Menu' }}
                    </div>

                    <a href="{{ route('dashboard', $q) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 transition {{ request()->routeIs('dashboard') ? 'neu-inset text-green-700 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                        <span class="h-2 w-2 rounded-full {{ request()->routeIs('dashboard') ? 'bg-green-600' : 'bg-slate-400' }}"></span>
                        {{ $isUrdu ? 'جائزہ و داخلے' : 'Overview & Admissions' }}
                    </a>

                    <a href="{{ route('admin.students.index', $q) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 transition {{ request()->routeIs('admin.students.*') ? 'neu-inset text-green-700 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                        <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.students.*') ? 'bg-green-600' : 'bg-slate-400' }}"></span>
                        {{ $isUrdu ? 'طلبہ' : 'Students' }}
                    </a>

                    <a href="{{ route('admin.attendance.index', $q) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 transition {{ request()->routeIs('admin.attendance.*') ? 'neu-inset text-green-700 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                        <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.attendance.*') ? 'bg-green-600' : 'bg-slate-400' }}"></span>
                        {{ $isUrdu ? 'حاضری' : 'Attendance' }}
                    </a>

                    <a href="{{ route('admin.fees.index', $q) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 transition {{ request()->routeIs('admin.fees.*') ? 'neu-inset text-green-700 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                        <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.fees.*') ? 'bg-green-600' : 'bg-slate-400' }}"></span>
                        {{ $isUrdu ? 'فیس واؤچرز' : 'Fee Vouchers' }}
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        {{ $isUrdu ? 'پورٹل' : 'Portal' }}
                    </div>

                    <a href="{{ route('home', $q) }}" target="_blank"
                       class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:text-slate-900 transition">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ $isUrdu ? 'عوامی ویب سائٹ ↗' : 'Public Website' }}
                    </a>
                </nav>
            </div>

            <div class="p-3 border-t border-slate-300/40">
                <div class="neu-inset p-3">
                    <div class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                    <div class="mt-2.5 flex items-center justify-between gap-2">
                        <a href="{{ route('profile.edit', $q) }}" class="text-xs font-medium text-green-600 hover:underline">
                            {{ $isUrdu ? 'پروفائل' : 'Profile' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-xs font-medium text-slate-500 hover:text-red-600">
                                {{ $isUrdu ? 'لاگ آؤٹ' : 'Log out' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 neu-body border-b border-white/60 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden neu-raised-sm px-3 py-2 text-slate-700">☰</button>
                    <div class="truncate">
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">
                            {{ $headerTitle ?? ($isUrdu ? 'ڈیش بورڈ' : 'Dashboard') }}
                        </h1>
                        @isset($headerSubtitle)
                            <p class="text-xs text-slate-500 hidden sm:block">{{ $headerSubtitle }}</p>
                        @endisset
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ request()->fullUrlWithQuery(['lang' => $isUrdu ? 'en' : 'ur']) }}"
                       class="neu-raised-sm px-3 py-1.5 text-xs font-semibold text-slate-700 whitespace-nowrap">
                        {{ $isUrdu ? 'EN' : 'اردو' }}
                    </a>
                    @isset($headerActions)
                        {{ $headerActions }}
                    @endisset
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div class="neu-card px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="neu-card px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="neu-card px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
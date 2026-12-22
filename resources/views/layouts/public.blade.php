<!DOCTYPE html>
<html lang="{{ $isUrdu ? 'ur' : 'en' }}" dir="{{ $isUrdu ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? ($isUrdu ? 'مدرسہ پورٹل' : 'Madarsa Portal') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neu-body antialiased min-h-screen flex flex-col">
    @php $q = ['lang' => $isUrdu ? 'ur' : 'en']; @endphp

    <header class="sticky top-0 z-30 neu-body border-b border-white/60">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home', $q) }}" class="flex items-center gap-3 shrink-0">
                    <div class="h-9 w-9 shrink-0 neu-btn-primary flex items-center justify-center font-bold text-sm">M</div>
                <div class="leading-tight">
                    <div class="text-sm font-bold text-slate-900">{{ $isUrdu ? 'مدرسہ پورٹل' : 'Madarsa Portal' }}</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-2 text-sm font-medium">
                <a href="{{ route('home', $q) }}" class="px-3.5 py-2 {{ request()->routeIs('home') ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600' }}">{{ $isUrdu ? 'صفحہ اول' : 'Home' }}</a>
                <a href="{{ route('admissions.create', $q) }}" class="px-3.5 py-2 {{ request()->routeIs('admissions.create') ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600' }}">{{ $isUrdu ? 'داخلہ' : 'Admissions' }}</a>
                <a href="{{ route('admissions.status', $q) }}" class="px-3.5 py-2 {{ request()->routeIs('admissions.status') ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600' }}">{{ $isUrdu ? 'اسٹیٹس' : 'Track Status' }}</a>
                <a href="{{ route('donate', $q) }}" class="px-3.5 py-2 {{ request()->routeIs('donate') ? 'neu-inset text-green-700 font-semibold' : 'neu-raised-sm text-slate-600' }}">{{ $isUrdu ? 'عطیات' : 'Donate' }}</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ request()->fullUrlWithQuery(['lang' => $isUrdu ? 'en' : 'ur']) }}" class="neu-raised-sm px-3 py-1.5 text-xs font-semibold text-slate-700">
                    {{ $isUrdu ? 'EN' : 'اردو' }}
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden md:inline-flex neu-btn-primary px-4 py-2 text-xs font-semibold">
                        {{ $isUrdu ? 'ڈیش بورڈ' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden md:inline-flex neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-800">
                        {{ $isUrdu ? 'ایڈمن' : 'Admin Login' }}
                    </a>
                @endauth

                <button type="button" id="public-menu-btn" onclick="togglePublicMenu()" class="md:hidden neu-raised-sm h-9 w-9 inline-flex items-center justify-center text-slate-700">☰</button>
            </div>

            <div id="public-menu-panel" class="hidden md:hidden absolute top-[calc(100%+10px)] {{ $isUrdu ? 'left-4' : 'right-4' }} w-60 neu-card p-2.5 space-y-1.5 text-sm font-medium z-40">
                <a href="{{ route('home', $q) }}" class="block px-3.5 py-2 rounded-xl text-slate-700 hover:bg-white/40">{{ $isUrdu ? 'صفحہ اول' : 'Home' }}</a>
                <a href="{{ route('admissions.create', $q) }}" class="block px-3.5 py-2 rounded-xl text-slate-700 hover:bg-white/40">{{ $isUrdu ? 'داخلہ' : 'Admissions' }}</a>
                <a href="{{ route('admissions.status', $q) }}" class="block px-3.5 py-2 rounded-xl text-slate-700 hover:bg-white/40">{{ $isUrdu ? 'اسٹیٹس' : 'Track Status' }}</a>
                <a href="{{ route('donate', $q) }}" class="block px-3.5 py-2 rounded-xl text-slate-700 hover:bg-white/40">{{ $isUrdu ? 'عطیات' : 'Donate' }}</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block text-center neu-btn-primary px-3.5 py-2 text-xs font-semibold">{{ $isUrdu ? 'ڈیش بورڈ' : 'Dashboard' }}</a>
                @else
                    <a href="{{ route('login') }}" class="block text-center neu-raised-sm px-3.5 py-2 text-xs font-semibold text-slate-800">{{ $isUrdu ? 'ایڈمن لاگ ان' : 'Admin Login' }}</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">
        @if (session('success'))
            <div class="neu-card px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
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

    <footer class="neu-body border-t border-white/60 mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>{{ $isUrdu ? '© ' . date('Y') . ' مدرسہ پورٹل' : '© ' . date('Y') . ' Madarsa Portal. All rights reserved.' }}</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('admissions.create', $q) }}" class="hover:text-green-600">{{ $isUrdu ? 'داخلہ' : 'Admissions' }}</a>
                <a href="{{ route('admissions.status', $q) }}" class="hover:text-green-600">{{ $isUrdu ? 'اسٹیٹس' : 'Track' }}</a>
                <a href="{{ route('donate', $q) }}" class="hover:text-green-600">{{ $isUrdu ? 'عطیات' : 'Donate' }}</a>
            </div>
        </div>
    </footer>

    <script>
        function togglePublicMenu() {
            const panel = document.getElementById('public-menu-panel');
            if (panel) panel.classList.toggle('hidden');
        }
        document.addEventListener('click', function (e) {
            const panel = document.getElementById('public-menu-panel');
            const btn = document.getElementById('public-menu-btn');
            if (!panel || !btn || panel.classList.contains('hidden')) return;
            if (!panel.contains(e.target) && !btn.contains(e.target)) panel.classList.add('hidden');
        });
    </script>
</body>
</html>
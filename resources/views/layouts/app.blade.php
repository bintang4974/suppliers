<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CLT Layup Manager') }} — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --clr-forest: #2D6A4F;
            --clr-forest-dark: #1B4332;
            --clr-forest-light: #52B788;
            --clr-forest-pale: #D8F3DC;
            --clr-sand: #F9F5F0;
            --clr-bark: #8B6552;
            --clr-charcoal: #1C1C1E;
            --clr-muted: #6B7280;
            --clr-border: #E5E7EB;
            --clr-white: #FFFFFF;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--clr-sand);
        }

        code,
        .mono {
            font-family: 'DM Mono', monospace;
        }
    </style>
</head>

<body class="h-full antialiased">

    <!-- Top nav -->
    <nav style="background:var(--clr-forest-dark);border-bottom:2px solid var(--clr-forest);" class="sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center gap-6">
                    <a href="{{ route('suppliers.index') }}"
                        class="flex items-center gap-2 text-white font-semibold text-sm">
                        <span style="background:var(--clr-forest-light);border-radius:6px;"
                            class="w-7 h-7 flex items-center justify-center text-white text-xs font-bold">CLT</span>
                        <span class="hidden sm:block">Layup Manager</span>
                    </a>
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('suppliers.index') }}"
                            class="px-3 py-1.5 text-sm rounded text-white/80 hover:text-white hover:bg-white/10 transition {{ request()->routeIs('suppliers.*') ? 'bg-white/15 text-white' : '' }}">Suppliers</a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-white/60 text-xs hidden sm:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-white/60 hover:text-white text-xs transition">Sign
                            out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-16 right-4 z-50 max-w-sm">
            <div style="background:var(--clr-forest);color:white;"
                class="rounded-lg px-4 py-3 shadow-lg text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-16 right-4 z-50 max-w-sm">
            <div class="bg-red-600 text-white rounded-lg px-4 py-3 shadow-lg text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Page content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{ $slot }}
    </main>

    @stack('modals')
    @stack('scripts')
</body>

</html>

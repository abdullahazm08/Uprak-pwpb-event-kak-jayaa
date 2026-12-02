<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SportEvent') · SportEvent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-black tracking-tight">
                <span class="grid size-9 place-items-center rounded-xl bg-slate-950 text-xs font-black text-lime-400">SE</span>
                <span>Sport<span class="text-lime-600">Event</span></span>
            </a>

            <nav class="flex flex-wrap items-center gap-1 text-sm font-semibold text-slate-600">
                <a href="{{ route('events.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-950">Event</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.events.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-950">Kelola Event</a>
                        <a href="{{ route('admin.registrations.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-950">Pendaftaran</a>
                        <a href="{{ route('admin.checkin.scanner') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-950">Scan QR</a>
                    @else
                        <a href="{{ route('registrations.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-950">Pendaftaran Saya</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <div class="hidden text-right sm:block">
                        <p class="max-w-40 truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p><span class="font-bold text-slate-900">SportEvent</span> · Platform pendaftaran event olahraga.</p>
            <p>Dibuat dengan Laravel &amp; Tailwind CSS.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

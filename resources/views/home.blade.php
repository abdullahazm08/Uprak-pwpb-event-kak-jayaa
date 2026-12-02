@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-slate-950 px-6 py-12 text-white sm:px-10 sm:py-16">
        <div class="pointer-events-none absolute -right-24 -top-24 size-80 rounded-full bg-lime-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-16 size-80 rounded-full bg-emerald-500/20 blur-3xl"></div>

        <div class="relative grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-bold uppercase tracking-widest text-lime-300">
                    <span class="size-1.5 rounded-full bg-lime-400"></span>
                    Platform event olahraga
                </span>

                <h1 class="mt-5 max-w-2xl text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl">
                    Temukan event.<br>
                    Daftar. <span class="text-lime-400">Tunjukkan performa terbaikmu.</span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300">
                    Dari lari kota sampai turnamen futsal, semua event olahraga favoritmu ada di satu tempat.
                    Daftar online, bayar dengan transfer, dan check-in cukup dengan QR code.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('events.index') }}" class="rounded-xl bg-lime-400 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-lime-300">
                        Jelajahi Event
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="rounded-xl border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                            Buat Akun Gratis
                        </a>
                    @endguest
                    @auth
                        @unless (auth()->user()->isAdmin())
                            <a href="{{ route('registrations.index') }}" class="rounded-xl border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                                Pendaftaran Saya
                            </a>
                        @endunless
                    @endauth
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-white/10 pt-6">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Event aktif</dt>
                        <dd class="mt-1 text-2xl font-black text-white">{{ $stats['events'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Peserta</dt>
                        <dd class="mt-1 text-2xl font-black text-white">{{ number_format($stats['participants'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Cabang</dt>
                        <dd class="mt-1 text-2xl font-black text-white">{{ $stats['sports'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur">
                @if ($events->isNotEmpty())
                    @php($featured = $events->first())
                    <p class="text-xs font-bold uppercase tracking-widest text-lime-300">Event terdekat</p>
                    <div class="mt-4 overflow-hidden rounded-2xl bg-white text-slate-900">
                        <div class="flex h-32 items-center justify-center bg-gradient-to-br from-emerald-800 via-slate-900 to-slate-950">
                            @if ($featured->poster_url)
                                <img src="{{ $featured->poster_url }}" alt="Poster {{ $featured->title }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-3xl font-black uppercase tracking-tight text-lime-400">{{ mb_substr($featured->sport_type, 0, 2) }}</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-bold uppercase tracking-wide text-emerald-700">{{ $featured->sport_type }}</span>
                            <h2 class="mt-1 text-lg font-bold leading-snug">{{ $featured->title }}</h2>
                            <p class="mt-2 text-sm text-slate-500">{{ $featured->start_at_label }}</p>
                            <p class="text-sm text-slate-500">{{ $featured->location }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-sm font-black text-slate-900">{{ $featured->formatted_price }}</span>
                                <a href="{{ route('events.show', $featured) }}" class="rounded-lg bg-slate-950 px-3 py-2 text-xs font-bold text-white hover:bg-slate-800">
                                    Daftar sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex h-full min-h-72 flex-col items-center justify-center text-center">
                        <span class="grid size-14 place-items-center rounded-2xl bg-lime-400/10 text-2xl">🏟️</span>
                        <p class="mt-4 text-sm font-semibold text-white">Belum ada event mendatang.</p>
                        <p class="mt-1 text-xs text-slate-400">Nantikan event olahraga berikutnya dari kami.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="mt-14">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Jadwal terbaru</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Event mendatang</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800">Lihat semua event &rarr;</a>
        </div>

        @if ($events->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <p class="text-lg font-bold text-slate-900">Belum ada event yang dibuka.</p>
                <p class="mt-1 text-sm text-slate-500">Silakan cek kembali dalam beberapa waktu ke depan.</p>
            </div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    @include('events._card', ['event' => $event])
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-16 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <span class="grid size-11 place-items-center rounded-xl bg-emerald-50 text-xl">📝</span>
            <h3 class="mt-4 font-bold text-slate-900">Daftar dalam hitungan menit</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Pilih event, isi akun, dan pendaftaranmu langsung tercatat tanpa perlu antre.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <span class="grid size-11 place-items-center rounded-xl bg-emerald-50 text-xl">🔒</span>
            <h3 class="mt-4 font-bold text-slate-900">Pembayaran aman &amp; terverifikasi</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Transfer manual, unggah bukti, lalu admin memverifikasi pembayaranmu.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <span class="grid size-11 place-items-center rounded-xl bg-emerald-50 text-xl">📱</span>
            <h3 class="mt-4 font-bold text-slate-900">Check-in dengan QR</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">QR dikirim lewat email setelah terkonfirmasi dan dipindai di lokasi event.</p>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Katalog Event')

@section('content')
    <div class="rounded-3xl bg-slate-950 px-6 py-10 text-white sm:px-10">
        <p class="text-xs font-bold uppercase tracking-widest text-lime-300">Katalog event</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">Pilih tantangan berikutnya.</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
            Temukan event olahraga yang sesuai dengan minat dan jadwalmu. Pendaftaran ditutup otomatis saat kuota penuh atau event dimulai.
        </p>

        <form method="GET" action="{{ route('events.index') }}" class="mt-7 grid gap-3 sm:grid-cols-[1fr_220px_auto]">
            <label class="sr-only" for="q">Cari event</label>
            <input
                id="q"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama event, lokasi, atau cabang olahraga..."
                class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-lime-400 focus:outline-none focus:ring-2 focus:ring-lime-400/40"
            >

            <label class="sr-only" for="sport">Cabang olahraga</label>
            <select
                id="sport"
                name="sport"
                class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white focus:border-lime-400 focus:outline-none focus:ring-2 focus:ring-lime-400/40"
            >
                <option value="" class="text-slate-900">Semua cabang</option>
                @foreach ($sportTypes as $type)
                    <option value="{{ $type }}" @selected($sport === $type) class="text-slate-900">{{ $type }}</option>
                @endforeach
            </select>

            <button type="submit" class="rounded-xl bg-lime-400 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-lime-300">
                Cari event
            </button>
        </form>
    </div>

    <div class="mt-8 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm font-semibold text-slate-600">
            {{ $events->total() }} event ditemukan
            @if ($search !== '')
                untuk &ldquo;{{ $search }}&rdquo;
            @endif
        </p>
        @if ($search !== '' || $sport !== '')
            <a href="{{ route('events.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800">Reset filter</a>
        @endif
    </div>

    @if ($events->isEmpty())
        <div class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-bold text-slate-900">Event tidak ditemukan.</p>
            <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau pilih cabang olahraga yang berbeda.</p>
        </div>
    @else
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($events as $event)
                @include('events._card', ['event' => $event])
            @endforeach
        </div>

        <div class="mt-8">{{ $events->links() }}</div>
    @endif
@endsection

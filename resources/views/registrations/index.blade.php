@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Akun saya</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Pendaftaran Saya</h1>
            <p class="mt-2 text-sm text-slate-500">Pantau status pembayaran dan akses QR check-in semua event yang Anda ikuti.</p>
        </div>
        <a href="{{ route('events.index') }}" class="rounded-xl bg-slate-950 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-slate-800">
            Cari event baru
        </a>
    </div>

    @if ($registrations->isEmpty())
        <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-slate-100 text-2xl">🏃</span>
            <p class="mt-4 text-lg font-bold text-slate-900">Belum ada pendaftaran.</p>
            <p class="mt-1 text-sm text-slate-500">Mulai dengan menjelajahi event olahraga yang tersedia.</p>
            <a href="{{ route('events.index') }}" class="mt-5 inline-block rounded-xl bg-lime-400 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-lime-300">
                Lihat katalog event
            </a>
        </div>
    @else
        <div class="mt-8 space-y-4">
            @foreach ($registrations as $registration)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                @include('partials.status-badge', ['status' => $registration->status])
                                <span class="text-xs font-semibold text-slate-400">#{{ strtoupper(substr($registration->registration_code, 0, 8)) }}</span>
                            </div>
                            <h2 class="mt-2 truncate text-lg font-bold text-slate-900">
                                <a href="{{ route('registrations.show', $registration) }}" class="hover:text-emerald-700">{{ $registration->event->title }}</a>
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $registration->event->start_at_label }} · {{ $registration->event->location }}</p>

                            @if ($registration->status === \App\Enums\RegistrationStatus::PendingPayment)
                                <p class="mt-2 text-xs font-semibold text-amber-700">
                                    Selesaikan pembayaran sebelum {{ $registration->formatted_payment_due }}.
                                </p>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <div class="text-right">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Biaya</p>
                                <p class="font-black text-slate-900">{{ $registration->event->formatted_price }}</p>
                            </div>
                            <a href="{{ route('registrations.show', $registration) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">
                                Detail
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $registrations->links() }}</div>
    @endif
@endsection

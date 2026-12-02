@extends('layouts.app')

@section('title', 'Check-in Peserta')

@section('content')
    @php
        use App\Enums\RegistrationStatus;
    @endphp

    <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Admin · Check-in</p>
    <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Check-in Peserta</h1>

    <div class="mt-6">@include('admin._nav')</div>

    @if ($registration->status === RegistrationStatus::Attended)
        <section class="rounded-3xl border border-emerald-200 bg-emerald-50 p-8 text-center">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-600 text-3xl text-white">✓</span>
            <h2 class="mt-4 text-2xl font-black text-emerald-900">Check-in berhasil</h2>
            <p class="mt-1 text-sm font-semibold text-emerald-800">{{ $registration->user->name }}</p>
            <p class="mt-1 text-sm text-emerald-700">{{ $registration->event->title }}</p>
            <p class="mt-3 text-sm text-emerald-800">
                Tercatat hadir pada <span class="font-bold">{{ $registration->formatted_attended_at }}</span>.
                @if ($registration->checkedInBy)
                    oleh {{ $registration->checkedInBy->name }}.
                @endif
            </p>
        </section>
    @elseif ($registration->status === RegistrationStatus::Confirmed)
        <section class="rounded-3xl border border-slate-200 bg-white p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Peserta terkonfirmasi</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-900">{{ $registration->user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $registration->user->email }}</p>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Event</dt>
                            <dd class="font-semibold text-slate-900">{{ $registration->event->title }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Waktu event</dt>
                            <dd class="font-semibold text-slate-900">{{ $registration->event->start_at_label }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Kode pendaftaran</dt>
                            <dd class="font-mono text-xs font-semibold text-slate-900">{{ $registration->registration_code }}</dd>
                        </div>
                    </dl>
                </div>

                <form method="POST" action="{{ route('admin.checkin.store', $registration) }}" class="w-full sm:w-56" onsubmit="return confirm('Konfirmasi kehadiran peserta ini?');">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-lime-400 px-4 py-4 text-sm font-black text-slate-950 hover:bg-lime-300">
                        Konfirmasi Kehadiran
                    </button>
                    <p class="mt-2 text-center text-xs text-slate-500">QR akan ditandai sudah digunakan.</p>
                </form>
            </div>
        </section>
    @else
        <section class="rounded-3xl border border-rose-200 bg-rose-50 p-6">
            <h2 class="text-lg font-bold text-rose-900">Peserta belum dapat check-in</h2>
            <p class="mt-2 text-sm text-rose-800">
                Status pendaftaran saat ini: <span class="font-bold">{{ $registration->status->label() }}</span>.
                Check-in hanya dapat dilakukan untuk pendaftaran yang sudah terkonfirmasi.
            </p>
            <p class="mt-2 text-sm text-rose-700">{{ $registration->user->name }} · {{ $registration->event->title }}</p>
        </section>
    @endif

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.checkin.scanner') }}" class="rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800">
            Scan QR berikutnya
        </a>
        <a href="{{ route('admin.registrations.show', $registration) }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100">
            Detail pendaftaran
        </a>
    </div>
@endsection

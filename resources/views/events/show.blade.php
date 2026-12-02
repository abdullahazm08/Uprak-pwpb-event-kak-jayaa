@extends('layouts.app')

@section('title', $event->title)

@section('content')
    @php
        use App\Enums\EventStatus;
        use App\Enums\RegistrationStatus;

        $activeRegistration = $registration && $registration->status !== RegistrationStatus::Cancelled;
        $registrationOpen = $event->isRegistrationOpen();
    @endphp

    <nav class="text-sm font-medium text-slate-500">
        <a href="{{ route('events.index') }}" class="hover:text-emerald-700">Event</a>
        <span class="mx-2">/</span>
        <span class="text-slate-900">{{ $event->title }}</span>
    </nav>

    <div class="mt-4 grid gap-8 lg:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            <div class="overflow-hidden rounded-3xl bg-slate-950">
                @if ($event->poster_url)
                    <img src="{{ $event->poster_url }}" alt="Poster {{ $event->title }}" class="max-h-[420px] w-full object-cover">
                @else
                    <div class="relative flex min-h-64 items-center justify-center bg-gradient-to-br from-slate-950 via-emerald-950 to-slate-900 px-6 py-16 text-center">
                        <div class="pointer-events-none absolute -right-20 -top-20 size-64 rounded-full bg-lime-400/20 blur-3xl"></div>
                        <div class="relative">
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-lime-300">{{ $event->sport_type }}</p>
                            <p class="mt-3 text-4xl font-black uppercase tracking-tight text-white/10 sm:text-6xl">{{ $event->sport_type }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">{{ $event->sport_type }}</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ $event->formatted_price }}</span>
                    @if ($event->status === EventStatus::Draft)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 ring-1 ring-inset ring-amber-200">Draft — belum tampil ke publik</span>
                    @endif
                </div>

                <h1 class="mt-3 text-3xl font-black leading-tight tracking-tight text-slate-900 sm:text-4xl">{{ $event->title }}</h1>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Waktu</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $event->start_at_label }}</p>
                        @if ($event->end_at_label)
                            <p class="text-sm text-slate-500">Selesai {{ $event->end_at_label }}</p>
                        @endif
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Lokasi</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $event->location }}</p>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-slate-900">Tentang event</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>
                </div>

                @if ($event->price > 0)
                    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-slate-900">Informasi pembayaran</h2>
                        <p class="mt-1 text-sm text-slate-500">Lakukan transfer ke rekening berikut, lalu unggah bukti pembayaran pada halaman pendaftaran.</p>

                        <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-4">
                                <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Bank</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $event->bank_name }}</dd>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nomor rekening</dt>
                                <dd class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $event->bank_account_number }}</dd>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Atas nama</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $event->bank_account_holder }}</dd>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nominal</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $event->formatted_price }}</dd>
                            </div>
                        </dl>

                        @if ($event->payment_instructions)
                            <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-relaxed text-amber-800">{{ $event->payment_instructions }}</p>
                        @endif
                    </div>
                @endif

                @if (auth()->user()?->isAdmin())
                    <div class="mt-6 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4">
                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">Edit event</a>
                        <a href="{{ route('admin.registrations.index', ['event' => $event->id]) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">Lihat pendaftaran</a>
                    </div>
                @endif
            </div>
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Biaya pendaftaran</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $event->formatted_price }}</p>

                <div class="mt-5">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                        <span>{{ $event->registered_count }} peserta terdaftar</span>
                        <span class="{{ $event->isFull() ? 'text-rose-600' : 'text-emerald-700' }}">
                            {{ $event->isFull() ? 'Kuota penuh' : 'Sisa '.$event->remaining_quota }}
                        </span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $event->isFull() ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $event->fill_percentage }}%"></div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Pendaftaran ditutup saat kuota penuh atau event dimulai.</p>
                </div>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    @auth
                        @if ($activeRegistration)
                            <p class="text-sm font-semibold text-slate-700">Anda sudah terdaftar pada event ini.</p>
                            <div class="mt-2">
                                @include('partials.status-badge', ['status' => $registration->status])
                            </div>
                            <a href="{{ route('registrations.show', $registration) }}" class="mt-4 block rounded-xl bg-slate-950 px-4 py-3 text-center text-sm font-bold text-white hover:bg-slate-800">
                                Lihat Pendaftaran Saya
                            </a>
                        @elseif (! $registrationOpen)
                            <p class="rounded-xl bg-slate-100 px-4 py-3 text-center text-sm font-semibold text-slate-600">
                                Pendaftaran untuk event ini sudah ditutup.
                            </p>
                        @else
                            <form method="POST" action="{{ route('registrations.store', $event) }}">
                                @csrf
                                <button type="submit" class="w-full rounded-xl bg-lime-400 px-4 py-3 text-sm font-black text-slate-950 transition hover:bg-lime-300">
                                    Daftar Sekarang
                                </button>
                            </form>
                            <p class="mt-3 text-center text-xs leading-relaxed text-slate-500">
                                @if ($event->price > 0)
                                    Selesaikan pembayaran dalam {{ config('events.payment_due_hours') }} jam setelah mendaftar.
                                @else
                                    Event gratis. QR check-in dikirim setelah admin mengonfirmasi pendaftaran.
                                @endif
                            </p>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block rounded-xl bg-lime-400 px-4 py-3 text-center text-sm font-black text-slate-950 transition hover:bg-lime-300">
                            Masuk untuk mendaftar
                        </a>
                        <p class="mt-3 text-center text-xs text-slate-500">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Daftar gratis</a>
                        </p>
                    @endauth
                </div>
            </div>

            @if ($otherEvents->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="font-bold text-slate-900">Event lainnya</h2>
                    <ul class="mt-4 space-y-4">
                        @foreach ($otherEvents as $other)
                            <li class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                                <a href="{{ route('events.show', $other) }}" class="text-sm font-bold text-slate-900 hover:text-emerald-700">{{ $other->title }}</a>
                                <p class="mt-1 text-xs text-slate-500">{{ $other->start_at_label }}</p>
                                <p class="text-xs text-slate-500">{{ $other->formatted_price }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
@endsection

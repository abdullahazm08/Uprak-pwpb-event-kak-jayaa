@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
    @php
        use App\Enums\RegistrationStatus;
    @endphp

    <nav class="text-sm font-medium text-slate-500">
        <a href="{{ route('admin.registrations.index') }}" class="hover:text-emerald-700">Kelola Pendaftaran</a>
        <span class="mx-2">/</span>
        <span class="text-slate-900">{{ $registration->user->name }}</span>
    </nav>

    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                @include('partials.status-badge', ['status' => $registration->status])
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kode: {{ strtoupper(substr($registration->registration_code, 0, 10)) }}</span>
            </div>
            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ $registration->event->title }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $registration->event->start_at_label }} · {{ $registration->event->location }}</p>
        </div>
        <a href="{{ route('admin.registrations.index') }}" class="shrink-0 rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">
            &larr; Kembali
        </a>
    </div>

    <div class="mt-6">@include('admin._nav')</div>

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-900">Data peserta</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nama</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Email</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Tanggal daftar</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->created_at->locale('id')->translatedFormat('d F Y H:i') }} WIB</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Biaya</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->event->formatted_price }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-900">Pembayaran</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Batas pembayaran</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->formatted_payment_due ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Bukti diunggah</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->payment_uploaded_at?->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Diverifikasi</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->payment_verified_at?->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Diverifikasi oleh</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $registration->verifiedBy?->name ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($registration->payment_note)
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="font-bold">Catatan penolakan terakhir</p>
                        <p class="mt-1 whitespace-pre-line">{{ $registration->payment_note }}</p>
                    </div>
                @endif

                @if ($registration->payment_proof_path)
                    <div class="mt-5">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Bukti pembayaran</p>
                        @if ($registration->payment_proof_is_image)
                            <a href="{{ route('admin.registrations.proof', $registration) }}" target="_blank" rel="noopener">
                                <img src="{{ route('admin.registrations.proof', $registration) }}" alt="Bukti pembayaran {{ $registration->user->name }}" class="mt-2 max-h-96 rounded-xl border border-slate-200 object-contain">
                            </a>
                        @else
                            <a href="{{ route('admin.registrations.proof', $registration) }}" target="_blank" rel="noopener" class="mt-2 inline-flex rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-200">
                                Buka file bukti ({{ strtoupper($registration->payment_proof_extension) }})
                            </a>
                        @endif
                    </div>
                @else
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Peserta belum mengunggah bukti pembayaran.</p>
                @endif
            </section>

            @if ($registration->status === RegistrationStatus::Confirmed || $registration->status === RegistrationStatus::Attended)
                <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                        <div class="mx-auto shrink-0 rounded-2xl bg-white p-3">
                            @if ($qrDataUri)
                                <img src="{{ $qrDataUri }}" alt="QR check-in" class="size-52">
                            @endif
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-emerald-900">QR check-in peserta</h2>
                            <p class="mt-2 text-sm text-emerald-800">
                                QR dikirim ke {{ $registration->user->email }} pada
                                {{ $registration->formatted_qr_sent_at ?? '—' }}.
                            </p>
                            @if ($registration->status === RegistrationStatus::Attended)
                                <p class="mt-2 text-sm font-semibold text-emerald-900">Sudah check-in pada {{ $registration->formatted_attended_at }}.</p>
                            @else
                                <a href="{{ route('admin.checkin.show', $registration) }}" class="mt-4 inline-block rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                                    Buka halaman check-in
                                </a>

                                <form method="POST" action="{{ route('admin.registrations.resend', $registration) }}" class="mt-3">
                                    @csrf
                                    <button type="submit" class="text-sm font-bold text-emerald-800 underline decoration-emerald-300 underline-offset-4 hover:text-emerald-900">
                                        Kirim ulang QR ke email
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::Cancelled)
                <section class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-slate-900">Pendaftaran dibatalkan</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Alasan: {{ $registration->cancellation_reason === \App\Models\EventRegistration::CANCELLATION_PAYMENT_TIMEOUT ? 'Batas pembayaran habis' : 'Dibatalkan admin' }}.
                        Dibatalkan pada {{ $registration->cancelled_at?->locale('id')->translatedFormat('d F Y H:i') ?? '—' }} WIB.
                    </p>
                    @if ($registration->cancellation_note)
                        <p class="mt-3 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm text-slate-700">{{ $registration->cancellation_note }}</p>
                    @endif
                </section>
            @endif
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            @if ($registration->canBeApproved())
                <section class="rounded-2xl border border-emerald-200 bg-white p-6">
                    <h2 class="font-bold text-slate-900">Konfirmasi pendaftaran</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Setelah disetujui, status berubah menjadi terkonfirmasi dan QR check-in otomatis dikirim ke email peserta.
                    </p>
                    <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                            Setujui &amp; kirim QR
                        </button>
                    </form>
                </section>
            @endif

            @if ($registration->canBeRejected())
                <section class="rounded-2xl border border-rose-200 bg-white p-6">
                    <h2 class="font-bold text-slate-900">Tolak bukti pembayaran</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Peserta akan dikembalikan ke status menunggu pembayaran dengan batas waktu {{ config('events.payment_due_hours') }} jam.
                    </p>
                    <form method="POST" action="{{ route('admin.registrations.reject', $registration) }}" class="mt-4 space-y-3">
                        @csrf
                        <label for="payment_note" class="block text-sm font-semibold text-slate-700">Alasan penolakan</label>
                        <textarea id="payment_note" name="payment_note" rows="3" required placeholder="Contoh: nominal transfer tidak sesuai." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"></textarea>
                        <button type="submit" class="w-full rounded-xl border border-rose-300 px-4 py-3 text-sm font-bold text-rose-700 hover:bg-rose-50">
                            Tolak bukti
                        </button>
                    </form>
                </section>
            @endif

            @if ($registration->status !== RegistrationStatus::Cancelled)
                <section class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="font-bold text-slate-900">Batalkan pendaftaran</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Pendaftaran akan dibatalkan dan kuota event dikembalikan. Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form method="POST" action="{{ route('admin.registrations.cancel', $registration) }}" class="mt-4 space-y-3" onsubmit="return confirm('Batalkan pendaftaran peserta ini?');">
                        @csrf
                        <label for="cancellation_note" class="block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="cancellation_note" name="cancellation_note" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"></textarea>
                        <button type="submit" class="w-full rounded-xl bg-slate-950 px-4 py-3 text-sm font-bold text-white hover:bg-slate-800">
                            Batalkan pendaftaran
                        </button>
                    </form>
                </section>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-bold text-slate-900">Event</h2>
                <p class="mt-2 font-semibold text-slate-900">{{ $registration->event->title }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $registration->event->start_at_label }}</p>
                <p class="text-sm text-slate-500">{{ $registration->event->location }}</p>
                <a href="{{ route('events.show', $registration->event) }}" class="mt-4 block rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-bold text-slate-700 hover:bg-slate-100">
                    Lihat halaman event
                </a>
            </section>
        </aside>
    </div>
@endsection

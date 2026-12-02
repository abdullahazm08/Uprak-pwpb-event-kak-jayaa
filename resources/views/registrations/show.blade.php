@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
    @php
        use App\Enums\RegistrationStatus;
        use App\Models\EventRegistration;

        $event = $registration->event;
    @endphp

    <nav class="text-sm font-medium text-slate-500">
        <a href="{{ route('registrations.index') }}" class="hover:text-emerald-700">Pendaftaran Saya</a>
        <span class="mx-2">/</span>
        <span class="text-slate-900">{{ $event->title }}</span>
    </nav>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                @include('partials.status-badge', ['status' => $registration->status])
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kode: {{ strtoupper(substr($registration->registration_code, 0, 10)) }}</span>
            </div>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $event->title }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $event->start_at_label }} · {{ $event->location }}</p>
        </div>
        <a href="{{ route('registrations.index') }}" class="shrink-0 rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">
            &larr; Semua pendaftaran
        </a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            @if ($registration->status === RegistrationStatus::PendingPayment)
                <section class="rounded-3xl border border-amber-200 bg-amber-50 p-6">
                    <h2 class="text-lg font-bold text-amber-900">Selesaikan pembayaran</h2>
                    <p class="mt-2 text-sm leading-relaxed text-amber-800">
                        Pendaftaran Anda tercatat. Lakukan transfer sebesar
                        <span class="font-black">{{ $event->formatted_price }}</span>
                        sebelum <span class="font-bold">{{ $registration->formatted_payment_due }}</span>.
                        Jika melewati batas waktu, pendaftaran dibatalkan otomatis dan kuota dikembalikan.
                    </p>

                    @if ($registration->payment_note)
                        <div class="mt-4 rounded-xl border border-rose-200 bg-white p-4 text-sm text-rose-700">
                            <p class="font-bold">Bukti pembayaran sebelumnya ditolak admin</p>
                            <p class="mt-1 whitespace-pre-line">{{ $registration->payment_note }}</p>
                        </div>
                    @endif

                    <dl class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl bg-white p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Bank</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $event->bank_name }}</dd>
                        </div>
                        <div class="rounded-xl bg-white p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nomor rekening</dt>
                            <dd class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $event->bank_account_number }}</dd>
                        </div>
                        <div class="rounded-xl bg-white p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Atas nama</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $event->bank_account_holder }}</dd>
                        </div>
                    </dl>

                    @if ($registration->canUploadProof())
                        <form method="POST" action="{{ route('registrations.proof.upload', $registration) }}" enctype="multipart/form-data" class="mt-5 rounded-xl border border-amber-200 bg-white p-4">
                            @csrf
                            <label for="payment_proof" class="block text-sm font-bold text-slate-900">Unggah bukti transfer</label>
                            <p class="mt-1 text-xs text-slate-500">Format JPG, PNG, WEBP, atau PDF. Maksimal 5 MB.</p>
                            <input id="payment_proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                                class="mt-3 block w-full cursor-pointer rounded-lg border border-slate-300 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-slate-700 hover:file:bg-slate-200">
                            <button type="submit" class="mt-4 rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800">
                                Kirim bukti pembayaran
                            </button>
                        </form>
                    @else
                        <p class="mt-4 rounded-xl border border-rose-200 bg-white p-4 text-sm font-semibold text-rose-700">
                            Batas waktu unggah bukti pembayaran sudah lewat. Pendaftaran akan segera dibatalkan otomatis oleh sistem.
                        </p>
                    @endif
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::PendingVerification)
                <section class="rounded-3xl border border-sky-200 bg-sky-50 p-6">
                    <h2 class="text-lg font-bold text-sky-900">Bukti pembayaran sedang diverifikasi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-sky-800">
                        Terima kasih. Admin akan memeriksa bukti pembayaran Anda. Setelah disetujui, QR check-in akan dikirim ke email
                        <span class="font-bold">{{ $registration->user->email }}</span>.
                    </p>
                    @if ($registration->payment_proof_path)
                        <a href="{{ route('registrations.proof.show', $registration) }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-sky-800 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">
                            Lihat bukti pembayaran
                        </a>
                    @endif
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::PendingConfirmation)
                <section class="rounded-3xl border border-indigo-200 bg-indigo-50 p-6">
                    <h2 class="text-lg font-bold text-indigo-900">Menunggu konfirmasi admin</h2>
                    <p class="mt-2 text-sm leading-relaxed text-indigo-800">
                        Pendaftaran Anda sudah diterima. Admin akan mengonfirmasi partisipasi Anda, lalu QR check-in dikirim ke email
                        <span class="font-bold">{{ $registration->user->email }}</span>.
                    </p>
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::Confirmed)
                <section class="rounded-3xl border border-emerald-200 bg-emerald-50 p-6">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                        <div class="mx-auto shrink-0 rounded-2xl bg-white p-3 shadow-sm">
                            @if ($qrDataUri)
                                <img src="{{ $qrDataUri }}" alt="QR check-in {{ $event->title }}" class="size-56">
                            @endif
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-emerald-900">Pendaftaran terkonfirmasi</h2>
                            <p class="mt-2 text-sm leading-relaxed text-emerald-800">
                                Tunjukkan QR code ini kepada admin di meja check-in saat hari event. QR hanya dapat dipakai satu kali.
                            </p>
                            <ul class="mt-3 space-y-1 text-sm text-emerald-800">
                                <li>• Datang lebih awal dan bawa identitas.</li>
                                <li>• QR juga dikirim ke email Anda.</li>
                                <li>• Jangan bagikan QR kepada orang lain.</li>
                            </ul>
                        </div>
                    </div>
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::Attended)
                <section class="rounded-3xl border border-lime-200 bg-lime-50 p-6">
                    <h2 class="text-lg font-bold text-lime-900">Anda sudah check-in</h2>
                    <p class="mt-2 text-sm leading-relaxed text-lime-800">
                        Kehadiran Anda tercatat pada <span class="font-bold">{{ $registration->formatted_attended_at }}</span>.
                        Terima kasih telah berpartisipasi!
                    </p>
                </section>
            @endif

            @if ($registration->status === RegistrationStatus::Cancelled)
                <section class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-slate-900">Pendaftaran dibatalkan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        @if ($registration->cancellation_reason === EventRegistration::CANCELLATION_PAYMENT_TIMEOUT)
                            Pendaftaran dibatalkan otomatis karena bukti pembayaran tidak diunggah sebelum batas waktu.
                        @elseif ($registration->cancellation_reason === EventRegistration::CANCELLATION_ADMIN)
                            Pendaftaran dibatalkan oleh admin.
                        @else
                            Pendaftaran ini telah dibatalkan.
                        @endif
                    </p>
                    @if ($registration->cancellation_note)
                        <p class="mt-3 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm text-slate-700">{{ $registration->cancellation_note }}</p>
                    @endif
                    <a href="{{ route('events.index') }}" class="mt-4 inline-block rounded-xl bg-lime-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-lime-300">
                        Cari event lain
                    </a>
                </section>
            @endif

            <section class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-900">Rincian pendaftaran</h2>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Biaya</dt>
                        <dd class="font-bold text-slate-900">{{ $event->formatted_price }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Tanggal daftar</dt>
                        <dd class="font-semibold text-slate-900">{{ $registration->created_at->locale('id')->translatedFormat('d F Y H:i') }} WIB</dd>
                    </div>
                    @if ($registration->payment_uploaded_at)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Bukti diunggah</dt>
                            <dd class="font-semibold text-slate-900">{{ $registration->payment_uploaded_at->locale('id')->translatedFormat('d F Y H:i') }} WIB</dd>
                        </div>
                    @endif
                    @if ($registration->payment_verified_at)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Diverifikasi</dt>
                            <dd class="font-semibold text-slate-900">{{ $registration->payment_verified_at->locale('id')->translatedFormat('d F Y H:i') }} WIB</dd>
                        </div>
                    @endif
                    @if ($registration->payment_proof_path)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Bukti pembayaran</dt>
                            <dd>
                                <a href="{{ route('registrations.proof.show', $registration) }}" target="_blank" rel="noopener" class="font-bold text-emerald-700 hover:text-emerald-800">Lihat file</a>
                            </dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Kode pendaftaran</dt>
                        <dd class="font-mono text-xs font-semibold text-slate-900">{{ $registration->registration_code }}</dd>
                    </div>
                </dl>
            </section>

            @if ($registration->status->isActive())
                <p class="rounded-xl bg-slate-100 px-4 py-3 text-xs leading-relaxed text-slate-500">
                    Pendaftaran tidak dapat dibatalkan sendiri melalui halaman ini. Jika Anda berhalangan hadir, silakan hubungi admin event.
                </p>
            @endif
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                @if ($event->poster_url)
                    <img src="{{ $event->poster_url }}" alt="Poster {{ $event->title }}" class="h-40 w-full object-cover">
                @else
                    <div class="flex h-28 items-center justify-center bg-gradient-to-br from-slate-950 to-emerald-950">
                        <span class="text-xs font-bold uppercase tracking-[0.3em] text-lime-300">{{ $event->sport_type }}</span>
                    </div>
                @endif
                <div class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Event</p>
                    <h2 class="mt-1 font-bold leading-snug text-slate-900">{{ $event->title }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Waktu</dt>
                            <dd class="font-semibold text-slate-900">{{ $event->start_at_label }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Lokasi</dt>
                            <dd class="font-semibold text-slate-900">{{ $event->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Peserta</dt>
                            <dd class="font-semibold text-slate-900">{{ $registration->user->name }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('events.show', $event) }}" class="mt-5 block rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-bold text-slate-700 hover:bg-slate-100">
                        Lihat halaman event
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 text-sm">
                <h2 class="font-bold text-slate-900">Butuh bantuan?</h2>
                <p class="mt-2 text-slate-500">Hubungi admin event jika ada kendala pembayaran atau check-in.</p>
                <p class="mt-2 font-semibold text-slate-900">admin@sportevent.test</p>
            </div>
        </aside>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Scan QR Check-in')

@section('content')
    <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Admin</p>
    <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Scan QR Check-in</h1>
    <p class="mt-2 text-sm text-slate-500">Gunakan kamera belakang HP untuk memindai QR peserta di lokasi event.</p>

    <div class="mt-6">@include('admin._nav')</div>

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div id="reader" class="overflow-hidden rounded-2xl bg-slate-950"></div>
            <p id="scanner-status" class="mt-3 text-sm font-medium text-slate-500">Menyiapkan kamera...</p>
            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                Izinkan akses kamera pada browser. Setelah QR terbaca, halaman check-in peserta akan terbuka otomatis.
                Kamera memerlukan koneksi HTTPS atau localhost.
            </p>
        </section>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-bold text-slate-900">Input kode manual</h2>
                <p class="mt-2 text-sm text-slate-500">Jika kamera tidak tersedia, masukkan kode pendaftaran atau tempel URL QR.</p>
                <form method="GET" action="{{ route('admin.checkin.lookup') }}" class="mt-4 space-y-3">
                    <label for="code" class="block text-sm font-semibold text-slate-700">Kode pendaftaran</label>
                    <input id="code" name="code" type="text" required placeholder="Tempel kode / URL QR"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 font-mono text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                    <button type="submit" class="w-full rounded-xl bg-slate-950 px-4 py-3 text-sm font-bold text-white hover:bg-slate-800">
                        Cari peserta
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800">
                <h2 class="font-bold">QR hanya berlaku sekali</h2>
                <p class="mt-2 leading-relaxed">Setelah check-in berhasil, QR yang sama tidak dapat dipakai lagi. Pastikan peserta yang hadir sesuai dengan data pendaftaran.</p>
            </section>
        </aside>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const status = document.getElementById('scanner-status');

            if (typeof Html5QrcodeScanner === 'undefined') {
                status.textContent = 'Pustaka scanner gagal dimuat. Periksa koneksi internet atau gunakan input kode manual.';
                return;
            }

            const scanner = new Html5QrcodeScanner('reader', {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0,
                rememberLastUsedCamera: true,
            }, false);

            function resolveTarget(decodedText) {
                const text = decodedText.trim();

                try {
                    const url = new URL(text);

                    if (url.origin === window.location.origin && /^\/admin\/checkin\/[^/]+\/?$/.test(url.pathname)) {
                        return url.href;
                    }
                } catch (error) {
                    // Not a URL, attempt to treat it as a registration code.
                }

                if (/^[A-Za-z0-9]+$/.test(text)) {
                    return '{{ url('/admin/checkin') }}/' + encodeURIComponent(text);
                }

                return null;
            }

            scanner.render(function (decodedText) {
                const target = resolveTarget(decodedText);

                if (!target) {
                    status.textContent = 'QR tidak dikenali. Pastikan Anda memindai QR check-in SportEvent.';
                    return;
                }

                status.textContent = 'QR terbaca. Membuka halaman check-in...';

                scanner.clear().catch(function () {}).finally(function () {
                    window.location.href = target;
                });
            }, function () {
                // Ignore per-frame decode errors.
            });
        });
    </script>
@endpush

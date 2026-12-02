@extends('layouts.app')

@section('title', 'Kelola Pendaftaran')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Admin</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Kelola Pendaftaran</h1>
            <p class="mt-2 text-sm text-slate-500">Verifikasi bukti pembayaran dan konfirmasi peserta event.</p>
        </div>
        <a href="{{ route('admin.checkin.scanner') }}" class="rounded-xl bg-slate-950 px-5 py-2.5 text-center text-sm font-bold text-white hover:bg-slate-800">
            Buka Scanner QR
        </a>
    </div>

    <div class="mt-6">@include('admin._nav')</div>

    <form method="GET" action="{{ route('admin.registrations.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 lg:grid-cols-[1fr_200px_220px_auto_auto]">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, event, atau kode..."
            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
        <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            <option value="">Semua status</option>
            @foreach ($statuses as $registrationStatus)
                <option value="{{ $registrationStatus->value }}" @selected($status === $registrationStatus)>{{ $registrationStatus->label() }}</option>
            @endforeach
        </select>
        <select name="event" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            <option value="">Semua event</option>
            @foreach ($events as $filterEvent)
                <option value="{{ $filterEvent->id }}" @selected($eventId === $filterEvent->id)>{{ $filterEvent->title }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-800">Filter</button>
        @if ($search !== '' || $status || $eventId > 0)
            <a href="{{ route('admin.registrations.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-bold text-slate-700 hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Bukti</th>
                        <th class="px-4 py-3">Didaftarkan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $registration)
                        <tr class="align-top">
                            <td class="px-4 py-4">
                                <p class="font-bold text-slate-900">{{ $registration->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $registration->user->email }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $registration->event->title }}</p>
                                <p class="text-xs text-slate-500">{{ $registration->event->start_at->locale('id')->translatedFormat('d M Y H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-4">
                                @include('partials.status-badge', ['status' => $registration->status])
                                @if ($registration->status === \App\Enums\RegistrationStatus::PendingPayment && $registration->payment_due_at)
                                    <p class="mt-1 text-xs text-amber-700">s.d. {{ $registration->payment_due_at->format('d M H:i') }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if ($registration->payment_proof_path)
                                    <a href="{{ route('admin.registrations.proof', $registration) }}" target="_blank" rel="noopener" class="font-bold text-emerald-700 hover:text-emerald-800">Lihat bukti</a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-slate-600">{{ $registration->created_at->locale('id')->translatedFormat('d M Y H:i') }}</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('admin.registrations.show', $registration) }}" class="inline-block rounded-lg bg-slate-950 px-3 py-1.5 text-xs font-bold text-white hover:bg-slate-800">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Tidak ada pendaftaran yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $registrations->links() }}</div>
@endsection

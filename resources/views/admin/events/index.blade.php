@extends('layouts.app')

@section('title', 'Kelola Event')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Admin</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Kelola Event</h1>
            <p class="mt-2 text-sm text-slate-500">Buat, ubah, dan atur status event olahraga.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="rounded-xl bg-lime-400 px-5 py-2.5 text-center text-sm font-black text-slate-950 hover:bg-lime-300">
            + Event Baru
        </a>
    </div>

    <div class="mt-6">@include('admin._nav')</div>

    <form method="GET" action="{{ route('admin.events.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_180px_auto_auto]">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari event, lokasi, cabang..."
            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
        <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            <option value="">Semua status</option>
            @foreach ($statuses as $eventStatus)
                <option value="{{ $eventStatus->value }}" @selected($status === $eventStatus)>{{ $eventStatus->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-800">Filter</button>
        @if ($search !== '' || $status)
            <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-bold text-slate-700 hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $event)
                        <tr class="align-top">
                            <td class="px-4 py-4">
                                <p class="font-bold text-slate-900">{{ $event->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $event->sport_type }} · {{ $event->location }}</p>
                            </td>
                            <td class="px-4 py-4 text-slate-600">
                                <p class="font-semibold text-slate-900">{{ $event->start_at->locale('id')->translatedFormat('d M Y') }}</p>
                                <p class="text-xs">{{ $event->start_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $event->formatted_price }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $event->active_registrations_count }} / {{ $event->quota }}</p>
                                <div class="mt-1 h-1.5 w-24 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $event->isFull() ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $event->fill_percentage }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ring-1 ring-inset {{ $event->status === \App\Enums\EventStatus::Published ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                    {{ $event->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('events.show', $event) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-100">Lihat</a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg bg-slate-950 px-3 py-1.5 text-xs font-bold text-white hover:bg-slate-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus event '.$event->title.'? Tindakan ini tidak dapat dibatalkan.') }});">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">
                                Belum ada event. <a href="{{ route('admin.events.create') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Buat event pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $events->links() }}</div>
@endsection

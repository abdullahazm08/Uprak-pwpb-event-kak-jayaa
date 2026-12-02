@php
    $links = [
        ['route' => 'admin.events.index', 'label' => 'Kelola Event', 'active' => request()->routeIs('admin.events.*')],
        ['route' => 'admin.registrations.index', 'label' => 'Pendaftaran', 'active' => request()->routeIs('admin.registrations.*')],
        ['route' => 'admin.checkin.scanner', 'label' => 'Scan QR', 'active' => request()->routeIs('admin.checkin.*')],
    ];
@endphp

<nav class="mb-6 flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}"
            class="rounded-xl px-4 py-2 text-sm font-bold transition {{ $link['active'] ? 'bg-slate-950 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
            {{ $link['label'] }}
        </a>
    @endforeach

    <a href="{{ route('events.index') }}" class="ml-auto rounded-xl px-4 py-2 text-sm font-bold text-emerald-700 hover:bg-emerald-50">
        Lihat situs publik &rarr;
    </a>
</nav>

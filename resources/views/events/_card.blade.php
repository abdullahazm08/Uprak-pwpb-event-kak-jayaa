@php
    $isFull = $event->isFull();
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
    <a href="{{ route('events.show', $event) }}" class="relative block h-44 overflow-hidden bg-slate-900">
        @if ($event->poster_url)
            <img src="{{ $event->poster_url }}" alt="Poster {{ $event->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900">
                <span class="text-4xl font-black uppercase tracking-tight text-lime-400">{{ mb_substr($event->sport_type, 0, 2) }}</span>
            </div>
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-slate-800 shadow-sm">
            {{ $event->sport_type }}
        </span>
        <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-bold shadow-sm {{ $event->price > 0 ? 'bg-slate-950 text-lime-400' : 'bg-lime-400 text-slate-950' }}">
            {{ $event->formatted_price }}
        </span>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $event->start_at_label }}</p>
        <h3 class="mt-1.5 text-lg font-bold leading-snug text-slate-900">
            <a href="{{ route('events.show', $event) }}" class="hover:text-emerald-700">{{ $event->title }}</a>
        </h3>
        <p class="mt-1 text-sm text-slate-500">{{ $event->location }}</p>

        <div class="mt-4">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                <span>{{ $event->registered_count }} / {{ $event->quota }} peserta</span>
                <span class="{{ $isFull ? 'text-rose-600' : 'text-emerald-700' }}">{{ $isFull ? 'Kuota penuh' : $event->remaining_quota.' slot tersisa' }}</span>
            </div>
            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $isFull ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $event->fill_percentage }}%"></div>
            </div>
        </div>

        <a href="{{ route('events.show', $event) }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            Lihat detail
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>

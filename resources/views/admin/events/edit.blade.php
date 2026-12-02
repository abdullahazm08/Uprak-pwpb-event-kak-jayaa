@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
    <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Admin · Event</p>
    <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900">Edit Event</h1>
    <p class="mt-2 text-sm text-slate-500">{{ $event->title }}</p>

    <div class="mt-6">@include('admin._nav')</div>

    @include('admin.events._form', [
        'action' => route('admin.events.update', $event),
        'method' => 'PUT',
        'submitLabel' => 'Simpan perubahan',
    ])
@endsection

@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto grid max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[0.9fr_1.1fr]">
        <div class="relative hidden flex-col justify-between overflow-hidden bg-slate-950 p-8 text-white lg:flex">
            <div class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-widest text-lime-300">Selamat datang kembali</p>
                <p class="mt-4 text-3xl font-black leading-tight">Lanjutkan perjalanan olahragamu.</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-400">Masuk untuk melihat status pendaftaran, mengunggah bukti pembayaran, dan mengakses QR check-in event.</p>
            </div>
            <div class="relative rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-slate-300">
                <p class="font-bold text-white">Demo akun</p>
                <p class="mt-1">Admin: <span class="font-mono text-lime-300">admin@sportevent.test</span></p>
                <p>Pengguna: <span class="font-mono text-lime-300">user@sportevent.test</span></p>
                <p class="mt-1">Kata sandi: <span class="font-mono text-lime-300">password</span></p>
            </div>
        </div>

        <div class="p-6 sm:p-10">
            <h1 class="text-2xl font-black tracking-tight text-slate-900">Masuk ke akun</h1>
            <p class="mt-1 text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a></p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Ingat saya
                </label>

                <button type="submit" class="w-full rounded-xl bg-slate-950 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                    Masuk
                </button>
            </form>
        </div>
    </div>
@endsection

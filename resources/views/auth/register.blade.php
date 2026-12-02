@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mx-auto grid max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[0.9fr_1.1fr]">
        <div class="relative hidden flex-col justify-between overflow-hidden bg-slate-950 p-8 text-white lg:flex">
            <div class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-widest text-lime-300">Gabung SportEvent</p>
                <p class="mt-4 text-3xl font-black leading-tight">Satu akun untuk semua event.</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-400">Daftar sekali, lalu ikuti berbagai event olahraga. Pantau status pembayaran dan akses QR check-in dari satu halaman.</p>
            </div>
            <ul class="relative space-y-3 text-sm text-slate-300">
                <li class="flex gap-2"><span class="text-lime-400">✓</span> Pendaftaran event online</li>
                <li class="flex gap-2"><span class="text-lime-400">✓</span> Upload bukti transfer</li>
                <li class="flex gap-2"><span class="text-lime-400">✓</span> QR check-in lewat email</li>
            </ul>
        </div>

        <div class="p-6 sm:p-10">
            <h1 class="text-2xl font-black tracking-tight text-slate-900">Buat akun baru</h1>
            <p class="mt-1 text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Masuk di sini</a></p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Ulangi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                    </div>
                </div>

                <p class="text-xs leading-relaxed text-slate-500">Kata sandi minimal 8 karakter. Dengan mendaftar, Anda menyetujui ketentuan penyelenggaraan event.</p>

                <button type="submit" class="w-full rounded-xl bg-lime-400 px-4 py-3 text-sm font-black text-slate-950 transition hover:bg-lime-300">
                    Daftar gratis
                </button>
            </form>
        </div>
    </div>
@endsection

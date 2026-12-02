@php
    $input = 'mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30';
    $label = 'block text-sm font-semibold text-slate-700';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold text-slate-900">Informasi event</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="{{ $label }}">Nama event</label>
                <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required class="{{ $input }}">
            </div>

            <div>
                <label for="sport_type" class="{{ $label }}">Cabang olahraga</label>
                <input id="sport_type" name="sport_type" type="text" value="{{ old('sport_type', $event->sport_type) }}" required placeholder="Contoh: Lari, Futsal, Sepeda" class="{{ $input }}">
            </div>

            <div>
                <label for="location" class="{{ $label }}">Lokasi</label>
                <input id="location" name="location" type="text" value="{{ old('location', $event->location) }}" required class="{{ $input }}">
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="{{ $label }}">Deskripsi</label>
                <textarea id="description" name="description" rows="5" required class="{{ $input }}">{{ old('description', $event->description) }}</textarea>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold text-slate-900">Jadwal &amp; kuota</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-3">
            <div>
                <label for="start_at" class="{{ $label }}">Waktu mulai</label>
                <input id="start_at" name="start_at" type="datetime-local" value="{{ old('start_at', $event->start_at?->format('Y-m-d\TH:i')) }}" required class="{{ $input }}">
            </div>
            <div>
                <label for="end_at" class="{{ $label }}">Waktu selesai <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="end_at" name="end_at" type="datetime-local" value="{{ old('end_at', $event->end_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}">
            </div>
            <div>
                <label for="quota" class="{{ $label }}">Kuota peserta</label>
                <input id="quota" name="quota" type="number" min="1" max="100000" value="{{ old('quota', $event->quota) }}" required class="{{ $input }}">
            </div>
        </div>
        <p class="mt-3 text-xs text-slate-500">Waktu menggunakan zona Asia/Jakarta (WIB).</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold text-slate-900">Harga &amp; pembayaran</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="price" class="{{ $label }}">Harga (Rupiah)</label>
                <input id="price" name="price" type="number" min="0" max="100000000" step="1000" value="{{ old('price', $event->price) }}" required class="{{ $input }}">
                <p class="mt-1 text-xs text-slate-500">Isi 0 untuk event gratis. Event berbayar wajib mengisi data rekening.</p>
            </div>
            <div>
                <label for="bank_name" class="{{ $label }}">Nama bank</label>
                <input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $event->bank_name) }}" placeholder="BCA / BRI / Mandiri" class="{{ $input }}">
            </div>
            <div>
                <label for="bank_account_number" class="{{ $label }}">Nomor rekening</label>
                <input id="bank_account_number" name="bank_account_number" type="text" value="{{ old('bank_account_number', $event->bank_account_number) }}" class="{{ $input }}">
            </div>
            <div>
                <label for="bank_account_holder" class="{{ $label }}">Nama pemilik rekening</label>
                <input id="bank_account_holder" name="bank_account_holder" type="text" value="{{ old('bank_account_holder', $event->bank_account_holder) }}" class="{{ $input }}">
            </div>
            <div class="sm:col-span-2">
                <label for="payment_instructions" class="{{ $label }}">Instruksi pembayaran <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea id="payment_instructions" name="payment_instructions" rows="3" class="{{ $input }}">{{ old('payment_instructions', $event->payment_instructions) }}</textarea>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold text-slate-900">Poster &amp; publikasi</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="poster" class="{{ $label }}">Poster event <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="poster" name="poster" type="file" accept=".jpg,.jpeg,.png,.webp"
                    class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP. Maksimal 4 MB.</p>

                @if ($event->poster_url)
                    <img src="{{ $event->poster_url }}" alt="Poster saat ini" class="mt-3 h-32 rounded-xl object-cover">
                @endif
            </div>

            <div>
                <label for="status" class="{{ $label }}">Status publikasi</label>
                <select id="status" name="status" class="{{ $input }}">
                    @foreach (\App\Enums\EventStatus::cases() as $eventStatus)
                        <option value="{{ $eventStatus->value }}" @selected(old('status', $event->status?->value) === $eventStatus->value)>{{ $eventStatus->label() }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Event draft tidak tampil di katalog publik.</p>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-lime-400 px-6 py-3 text-sm font-black text-slate-950 hover:bg-lime-300">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
            Batal
        </a>
    </div>
</form>

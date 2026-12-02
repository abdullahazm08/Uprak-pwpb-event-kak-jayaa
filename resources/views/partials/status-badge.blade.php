@php
    use App\Enums\RegistrationStatus;

    $classes = match ($status) {
        RegistrationStatus::PendingPayment => 'bg-amber-50 text-amber-700 ring-amber-200',
        RegistrationStatus::PendingVerification => 'bg-sky-50 text-sky-700 ring-sky-200',
        RegistrationStatus::PendingConfirmation => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        RegistrationStatus::Confirmed => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        RegistrationStatus::Attended => 'bg-lime-50 text-lime-700 ring-lime-200',
        RegistrationStatus::Cancelled => 'bg-slate-100 text-slate-600 ring-slate-200',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold ring-1 ring-inset {{ $classes }}">
    {{ $status->label() }}
</span>

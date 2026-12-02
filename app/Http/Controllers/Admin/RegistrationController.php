<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Mail\RegistrationConfirmed;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class RegistrationController extends Controller
{
    /**
     * Show all registrations for admin verification.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = RegistrationStatus::tryFrom($request->string('status')->toString());
        $eventId = $request->integer('event');

        $registrations = EventRegistration::query()
            ->with(['event', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('event', fn ($query) => $query
                            ->where('title', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status->value))
            ->when($eventId > 0, fn ($query) => $query->where('event_id', $eventId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'search' => $search,
            'status' => $status,
            'statuses' => RegistrationStatus::cases(),
            'events' => Event::query()->orderBy('title')->get(['id', 'title']),
            'eventId' => $eventId,
        ]);
    }

    /**
     * Show a registration for verification.
     */
    public function show(EventRegistration $registration, QrCodeService $qrCode): View
    {
        $registration->load(['event', 'user', 'verifiedBy', 'checkedInBy']);

        $qrDataUri = $registration->hasQr()
            ? $qrCode->dataUri($registration->checkinUrl())
            : null;

        return view('admin.registrations.show', compact('registration', 'qrDataUri'));
    }

    /**
     * Approve a registration and email the check-in QR code.
     */
    public function approve(Request $request, EventRegistration $registration): RedirectResponse
    {
        $registration->loadMissing(['event', 'user']);

        if (! $registration->canBeApproved()) {
            return back()->withErrors([
                'registration' => 'Pendaftaran ini tidak berada pada status yang dapat disetujui.',
            ]);
        }

        DB::transaction(function () use ($request, $registration): void {
            $registration->update([
                'status' => RegistrationStatus::Confirmed,
                'payment_verified_at' => $registration->isPaidEvent() ? now() : null,
                'payment_verified_by' => $registration->isPaidEvent() ? $request->user()->id : null,
            ]);
        });

        $mailWarning = null;

        try {
            Mail::to($registration->user->email)->send(
                new RegistrationConfirmed($registration->fresh(['event', 'user']))
            );

            $registration->update(['qr_sent_at' => now()]);
        } catch (Throwable $exception) {
            report($exception);

            $mailWarning = 'Pendaftaran sudah dikonfirmasi, tetapi email QR gagal dikirim. Gunakan tombol kirim ulang QR setelah konfigurasi mail diperbaiki.';
        }

        $redirect = redirect()
            ->route('admin.registrations.show', $registration)
            ->with('status', 'Pendaftaran disetujui. QR check-in telah dikirim ke '.$registration->user->email.'.');

        return $mailWarning
            ? $redirect->withErrors(['mail' => $mailWarning])
            : $redirect;
    }

    /**
     * Resend the check-in QR code to the participant.
     */
    public function resend(EventRegistration $registration): RedirectResponse
    {
        $registration->loadMissing(['event', 'user']);

        if ($registration->status !== RegistrationStatus::Confirmed) {
            return back()->withErrors([
                'registration' => 'QR check-in hanya dapat dikirim ulang untuk pendaftaran yang berstatus terkonfirmasi.',
            ]);
        }

        try {
            Mail::to($registration->user->email)->send(new RegistrationConfirmed($registration));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'mail' => 'Email QR gagal dikirim. Periksa konfigurasi mail lalu coba lagi.',
            ]);
        }

        $registration->update(['qr_sent_at' => now()]);

        return back()->with('status', 'QR check-in berhasil dikirim ulang ke '.$registration->user->email.'.');
    }

    /**
     * Reject a payment proof and give the participant a new payment window.
     */
    public function reject(Request $request, EventRegistration $registration): RedirectResponse
    {
        if (! $registration->canBeRejected()) {
            return back()->withErrors([
                'registration' => 'Hanya bukti pembayaran yang menunggu verifikasi yang dapat ditolak.',
            ]);
        }

        $validated = $request->validate([
            'payment_note' => ['required', 'string', 'max:1000'],
        ]);

        $registration->update([
            'status' => RegistrationStatus::PendingPayment,
            'payment_note' => $validated['payment_note'],
            'payment_due_at' => now()->addHours(config('events.payment_due_hours')),
        ]);

        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with('status', 'Bukti pembayaran ditolak. Peserta diberi waktu '.config('events.payment_due_hours').' jam untuk mengunggah ulang.');
    }

    /**
     * Cancel a registration on behalf of the participant.
     */
    public function cancel(Request $request, EventRegistration $registration): RedirectResponse
    {
        if ($registration->status === RegistrationStatus::Cancelled) {
            return back()->withErrors([
                'registration' => 'Pendaftaran ini sudah dibatalkan.',
            ]);
        }

        $validated = $request->validate([
            'cancellation_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $registration->update([
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => EventRegistration::CANCELLATION_ADMIN,
            'cancellation_note' => $validated['cancellation_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with('status', 'Pendaftaran dibatalkan dan kuota event dikembalikan.');
    }
}

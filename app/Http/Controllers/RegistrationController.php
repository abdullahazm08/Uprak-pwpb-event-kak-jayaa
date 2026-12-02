<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class RegistrationController extends Controller
{
    /**
     * Show the authenticated participant's registrations.
     */
    public function index(Request $request): View
    {
        $registrations = $request->user()
            ->registrations()
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Register the authenticated user for an event.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();

        $registration = DB::transaction(function () use ($event, $user): EventRegistration {
            $event = Event::query()->whereKey($event->id)->lockForUpdate()->firstOrFail();
            $event->loadCount('activeRegistrations');

            if ($event->status !== EventStatus::Published || ! $event->start_at->isFuture()) {
                throw ValidationException::withMessages([
                    'event' => 'Pendaftaran untuk event ini sudah ditutup.',
                ]);
            }

            if ($event->isFull()) {
                throw ValidationException::withMessages([
                    'event' => 'Kuota event ini sudah penuh.',
                ]);
            }

            $alreadyRegistered = $event->registrations()
                ->where('user_id', $user->id)
                ->where('status', '!=', RegistrationStatus::Cancelled->value)
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'event' => 'Anda sudah terdaftar pada event ini.',
                ]);
            }

            $isPaid = $event->price > 0;

            return $event->registrations()->create([
                'user_id' => $user->id,
                'status' => $isPaid ? RegistrationStatus::PendingPayment : RegistrationStatus::PendingConfirmation,
                'payment_due_at' => $isPaid
                    ? now()->addHours(config('events.payment_due_hours'))
                    : null,
            ]);
        });

        $message = $registration->status === RegistrationStatus::PendingPayment
            ? 'Pendaftaran berhasil. Selesaikan pembayaran sebelum '.$registration->formatted_payment_due.'.'
            : 'Pendaftaran berhasil. Menunggu konfirmasi admin sebelum QR check-in diterbitkan.';

        return redirect()
            ->route('registrations.show', $registration)
            ->with('status', $message);
    }

    /**
     * Show a registration owned by the authenticated user.
     */
    public function show(Request $request, EventRegistration $registration, QrCodeService $qrCode): View
    {
        $this->authorizeRegistration($request, $registration);

        $registration->load(['event', 'user', 'verifiedBy']);

        $qrDataUri = $registration->hasQr()
            ? $qrCode->dataUri($registration->checkinUrl())
            : null;

        return view('registrations.show', compact('registration', 'qrDataUri'));
    }

    /**
     * Upload or replace the payment proof for a registration.
     */
    public function uploadProof(Request $request, EventRegistration $registration): RedirectResponse
    {
        $this->authorizeRegistration($request, $registration);

        if (! $registration->isPaidEvent()) {
            return back()->withErrors(['payment_proof' => 'Event ini gratis dan tidak memerlukan bukti pembayaran.']);
        }

        if (! $registration->canUploadProof()) {
            return back()->withErrors([
                'payment_proof' => $registration->status === RegistrationStatus::PendingPayment
                    ? 'Batas waktu unggah bukti pembayaran sudah lewat.'
                    : 'Bukti pembayaran tidak dapat diunggah pada status pendaftaran ini.',
            ]);
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'local');

        if ($registration->payment_proof_path) {
            Storage::disk('local')->delete($registration->payment_proof_path);
        }

        $registration->update([
            'payment_proof_path' => $path,
            'payment_uploaded_at' => now(),
            'payment_note' => null,
            'status' => RegistrationStatus::PendingVerification,
        ]);

        return redirect()
            ->route('registrations.show', $registration)
            ->with('status', 'Bukti pembayaran berhasil diunggah. Admin akan memverifikasi pembayaran Anda.');
    }

    /**
     * Stream the payment proof to its owner or an admin.
     */
    public function proof(Request $request, EventRegistration $registration): Response
    {
        $this->authorizeRegistration($request, $registration);

        abort_unless(
            $registration->payment_proof_path && Storage::disk('local')->exists($registration->payment_proof_path),
            404
        );

        return Storage::disk('local')->response($registration->payment_proof_path);
    }

    private function authorizeRegistration(Request $request, EventRegistration $registration): void
    {
        abort_unless(
            $registration->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );
    }
}

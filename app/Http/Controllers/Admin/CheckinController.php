<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckinController extends Controller
{
    /**
     * Show the QR scanner page.
     */
    public function scanner(): View
    {
        return view('admin.checkin.scanner');
    }

    /**
     * Look up a registration by its code or check-in URL.
     */
    public function lookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:500'],
        ], [
            'code.required' => 'Masukkan kode pendaftaran atau URL QR.',
        ]);

        $code = trim($validated['code']);

        if (filter_var($code, FILTER_VALIDATE_URL)) {
            $code = basename((string) parse_url($code, PHP_URL_PATH));
        }

        $registration = EventRegistration::query()
            ->where('registration_code', $code)
            ->first();

        if (! $registration) {
            return back()->withErrors(['code' => 'Peserta dengan kode tersebut tidak ditemukan.']);
        }

        return redirect()->route('admin.checkin.show', $registration);
    }

    /**
     * Show the scanned registration and check-in action.
     */
    public function show(EventRegistration $registration): View
    {
        $registration->load(['event', 'user', 'checkedInBy']);

        return view('admin.checkin.show', compact('registration'));
    }

    /**
     * Mark a confirmed registration as attended.
     */
    public function store(Request $request, EventRegistration $registration): RedirectResponse
    {
        if ($registration->status === RegistrationStatus::Attended) {
            return redirect()
                ->route('admin.checkin.show', $registration)
                ->with('status', 'Peserta ini sudah tercatat hadir pada '.$registration->formatted_attended_at.'.');
        }

        if (! $registration->canBeCheckedIn()) {
            return redirect()
                ->route('admin.checkin.show', $registration)
                ->withErrors(['checkin' => 'Peserta belum memiliki QR check-in yang valid. Status saat ini: '.$registration->status->label().'.']);
        }

        $updated = EventRegistration::query()
            ->whereKey($registration->id)
            ->where('status', RegistrationStatus::Confirmed->value)
            ->update([
                'status' => RegistrationStatus::Attended->value,
                'attended_at' => now(),
                'checked_in_by' => $request->user()->id,
            ]);

        if ($updated === 0) {
            return redirect()
                ->route('admin.checkin.show', $registration)
                ->withErrors(['checkin' => 'Check-in gagal. QR mungkin sudah dipakai atau status pendaftaran berubah.']);
        }

        return redirect()
            ->route('admin.checkin.show', $registration->refresh())
            ->with('status', 'Check-in berhasil untuk '.$registration->user->name.'. Selamat bertanding!');
    }
}

<?php

namespace App\Console\Commands;

use App\Enums\RegistrationStatus;
use App\Models\EventRegistration;
use Illuminate\Console\Command;

class CancelExpiredRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'registrations:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel unpaid registrations whose payment window has expired';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $cancelled = 0;

        EventRegistration::query()
            ->where('status', RegistrationStatus::PendingPayment->value)
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<=', now())
            ->chunkById(100, function ($registrations) use (&$cancelled): void {
                foreach ($registrations as $registration) {
                    $updated = EventRegistration::query()
                        ->whereKey($registration->id)
                        ->where('status', RegistrationStatus::PendingPayment->value)
                        ->update([
                            'status' => RegistrationStatus::Cancelled->value,
                            'cancelled_at' => now(),
                            'cancellation_reason' => EventRegistration::CANCELLATION_PAYMENT_TIMEOUT,
                            'cancellation_note' => 'Batas waktu pembayaran habis.',
                        ]);

                    $cancelled += $updated;
                }
            });

        $this->info("Cancelled {$cancelled} expired registration(s).");

        return self::SUCCESS;
    }
}

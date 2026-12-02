<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case PendingPayment = 'pending_payment';
    case PendingVerification = 'pending_verification';
    case PendingConfirmation = 'pending_confirmation';
    case Confirmed = 'confirmed';
    case Attended = 'attended';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu Pembayaran',
            self::PendingVerification => 'Menunggu Verifikasi',
            self::PendingConfirmation => 'Menunggu Konfirmasi',
            self::Confirmed => 'Terkonfirmasi',
            self::Attended => 'Sudah Hadir',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function isActive(): bool
    {
        return $this !== self::Cancelled;
    }

    public function isAwaitingAdmin(): bool
    {
        return in_array($this, [self::PendingVerification, self::PendingConfirmation], true);
    }

    public function isPaidState(): bool
    {
        return in_array($this, [self::Confirmed, self::Attended], true);
    }
}

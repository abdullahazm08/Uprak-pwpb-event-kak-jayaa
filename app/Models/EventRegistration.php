<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Database\Factories\EventRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'event_id',
    'user_id',
    'registration_code',
    'status',
    'payment_due_at',
    'payment_proof_path',
    'payment_uploaded_at',
    'payment_verified_at',
    'payment_verified_by',
    'payment_note',
    'qr_sent_at',
    'attended_at',
    'checked_in_by',
    'cancelled_at',
    'cancellation_reason',
    'cancellation_note',
])]
class EventRegistration extends Model
{
    /** @use HasFactory<EventRegistrationFactory> */
    use HasFactory;

    public const CANCELLATION_PAYMENT_TIMEOUT = 'payment_timeout';

    public const CANCELLATION_ADMIN = 'admin';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'payment_due_at' => 'datetime',
            'payment_uploaded_at' => 'datetime',
            'payment_verified_at' => 'datetime',
            'qr_sent_at' => 'datetime',
            'attended_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $registration): void {
            $registration->registration_code ??= Str::random(48);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'registration_code';
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_verified_by');
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function isPaidEvent(): bool
    {
        return $this->event->price > 0;
    }

    public function canUploadProof(): bool
    {
        return $this->status === RegistrationStatus::PendingPayment
            && $this->payment_due_at?->isFuture();
    }

    public function canBeApproved(): bool
    {
        return $this->status->isAwaitingAdmin();
    }

    public function canBeRejected(): bool
    {
        return $this->status === RegistrationStatus::PendingVerification;
    }

    public function canBeCheckedIn(): bool
    {
        return $this->status === RegistrationStatus::Confirmed;
    }

    public function hasQr(): bool
    {
        return $this->status->isPaidState();
    }

    public function checkinUrl(): string
    {
        return route('admin.checkin.show', $this);
    }

    public function getPaymentProofExtensionAttribute(): ?string
    {
        return $this->payment_proof_path
            ? strtolower(pathinfo($this->payment_proof_path, PATHINFO_EXTENSION))
            : null;
    }

    public function getPaymentProofIsImageAttribute(): bool
    {
        return in_array($this->payment_proof_extension, ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    public function getFormattedPaymentDueAttribute(): ?string
    {
        return $this->payment_due_at?->copy()->locale('id')->translatedFormat('d F Y H:i').' WIB';
    }

    public function getFormattedAttendedAtAttribute(): ?string
    {
        return $this->attended_at?->copy()->locale('id')->translatedFormat('d F Y H:i').' WIB';
    }

    public function getFormattedQrSentAtAttribute(): ?string
    {
        return $this->qr_sent_at?->copy()->locale('id')->translatedFormat('d F Y H:i').' WIB';
    }
}

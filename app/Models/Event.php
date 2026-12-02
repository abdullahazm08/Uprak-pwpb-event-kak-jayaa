<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'created_by',
    'title',
    'slug',
    'sport_type',
    'description',
    'location',
    'start_at',
    'end_at',
    'quota',
    'price',
    'bank_name',
    'bank_account_number',
    'bank_account_holder',
    'payment_instructions',
    'poster_path',
    'status',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'quota' => 'integer',
            'price' => 'integer',
            'status' => EventStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()
            ->where('status', '!=', RegistrationStatus::Cancelled->value);
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', EventStatus::Published->value);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    public function getRegisteredCountAttribute(): int
    {
        return (int) ($this->attributes['active_registrations_count'] ?? $this->activeRegistrations()->count());
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->registered_count);
    }

    public function isFull(): bool
    {
        return $this->remaining_quota <= 0;
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === EventStatus::Published
            && $this->start_at->isFuture()
            && ! $this->isFull();
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price > 0
            ? 'Rp '.number_format($this->price, 0, ',', '.')
            : 'Gratis';
    }

    public function getStartAtLabelAttribute(): string
    {
        return $this->start_at->copy()->locale('id')->translatedFormat('l, d F Y H:i').' WIB';
    }

    public function getEndAtLabelAttribute(): ?string
    {
        return $this->end_at?->copy()->locale('id')->translatedFormat('l, d F Y H:i').' WIB';
    }

    public function getRegistrationDeadlineLabelAttribute(): string
    {
        return $this->start_at->copy()->locale('id')->translatedFormat('l, d F Y H:i').' WIB';
    }

    public function getFillPercentageAttribute(): int
    {
        if ($this->quota <= 0) {
            return 100;
        }

        return min(100, (int) round(($this->registered_count / $this->quota) * 100));
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster_path
            ? Storage::disk('public')->url($this->poster_path)
            : null;
    }
}

<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function isActive(): bool
    {
        return match ($this) {
            self::Pending, self::Approved => true,
            default => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'В ожидании',
            self::Approved  => 'Подтверждена',
            self::Rejected  => 'Отклонена',
            self::Cancelled => 'Отменена',
            self::Completed => 'Завершена',
        };
    }
}

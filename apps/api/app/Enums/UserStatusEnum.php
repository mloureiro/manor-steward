<?php

namespace App\Enums;

enum UserStatusEnum: int
{
    case PENDING = 1;
    case ACTIVE = 2;
    case SUSPENDED = 3;
    case DEACTIVATED = 4;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'pending',
            self::ACTIVE => 'active',
            self::SUSPENDED => 'suspended',
            self::DEACTIVATED => 'deactivated',
        };
    }

    public static function fromLabel(string $label): self
    {
        return match ($label) {
            'pending' => self::PENDING,
            'active' => self::ACTIVE,
            'suspended' => self::SUSPENDED,
            'deactivated' => self::DEACTIVATED,
            default => throw new \ValueError("Invalid status label: $label"),
        };
    }
}

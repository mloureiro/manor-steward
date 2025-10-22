<?php

namespace App\Enums;

enum UserTypeEnum: int
{
    case ACCOUNT_HOLDER = 1;
    case BRAND_ADMIN = 2;
    case HOTEL_MANAGER = 3;
    case HOTEL_STAFF = 4;

    public function label(): string
    {
        return match ($this) {
            self::ACCOUNT_HOLDER => 'account_holder',
            self::BRAND_ADMIN => 'brand_admin',
            self::HOTEL_MANAGER => 'hotel_manager',
            self::HOTEL_STAFF => 'hotel_staff',
        };
    }

    public static function fromLabel(string $label): self
    {
        return match ($label) {
            'account_holder' => self::ACCOUNT_HOLDER,
            'brand_admin' => self::BRAND_ADMIN,
            'hotel_manager' => self::HOTEL_MANAGER,
            'hotel_staff' => self::HOTEL_STAFF,
            default => throw new \ValueError("Invalid user type: $label"),
        };
    }

    public function canSelfRegister(): bool
    {
        return match ($this) {
            self::ACCOUNT_HOLDER, self::BRAND_ADMIN => true,
            self::HOTEL_MANAGER, self::HOTEL_STAFF => false,
        };
    }
}

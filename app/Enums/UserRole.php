<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case SalesManager = 'sales_manager';
    case SalesRep = 'sales_rep';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Администратор',
            self::SalesManager => 'Руководитель продаж',
            self::SalesRep => 'Менеджер продаж',
            self::Viewer => 'Наблюдатель',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Admin => 'teal',
            self::SalesManager => 'blue',
            self::SalesRep => 'amber',
            self::Viewer => 'slate',
        };
    }

    public function canManageAllRecords(): bool
    {
        return in_array($this, [self::Admin, self::SalesManager], true);
    }

    public function isReadOnly(): bool
    {
        return $this === self::Viewer;
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Qualified = 'qualified';
    case Converted = 'converted';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новый',
            self::Contacted => 'Связались',
            self::Qualified => 'Квалифицирован',
            self::Converted => 'Конвертирован',
            self::Lost => 'Потерян',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::New => 'blue',
            self::Contacted => 'amber',
            self::Qualified => 'teal',
            self::Converted => 'green',
            self::Lost => 'red',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

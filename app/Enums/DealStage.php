<?php

namespace App\Enums;

enum DealStage: string
{
    case Incoming = 'incoming';
    case Qualification = 'qualification';
    case Proposal = 'proposal';
    case Negotiation = 'negotiation';
    case Won = 'won';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::Incoming => 'Входящие',
            self::Qualification => 'Квалификация',
            self::Proposal => 'Предложение',
            self::Negotiation => 'Переговоры',
            self::Won => 'Выиграна',
            self::Lost => 'Потеряна',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Incoming => 'blue',
            self::Qualification => 'teal',
            self::Proposal => 'amber',
            self::Negotiation => 'orange',
            self::Won => 'green',
            self::Lost => 'red',
        };
    }

    public function defaultProbability(): int
    {
        return match ($this) {
            self::Incoming => 10,
            self::Qualification => 25,
            self::Proposal => 50,
            self::Negotiation => 75,
            self::Won => 100,
            self::Lost => 0,
        };
    }

    public function next(): ?self
    {
        return match ($this) {
            self::Incoming => self::Qualification,
            self::Qualification => self::Proposal,
            self::Proposal => self::Negotiation,
            self::Negotiation => self::Won,
            self::Won, self::Lost => null,
        };
    }

    public function previous(): ?self
    {
        return match ($this) {
            self::Incoming => null,
            self::Qualification => self::Incoming,
            self::Proposal => self::Qualification,
            self::Negotiation => self::Proposal,
            self::Won, self::Lost => self::Negotiation,
        };
    }

    public function isClosed(): bool
    {
        return in_array($this, [self::Won, self::Lost], true);
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

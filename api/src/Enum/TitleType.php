<?php

namespace App\Enum;

enum TitleType: string
{
    case FILM = 'FILM';
    case SERIES = 'SERIES';

    public static function casesAsStrings(): array
    {
        return array_map(static fn (self $case) => $case->value, self::cases());
    }
}

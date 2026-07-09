<?php

namespace App\Enums;

enum SessionStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Closed = 'closed';

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}

<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
    case Excused = 'excused';

    /** Statuses that count toward "attended" for percentage calculations. */
    public function countsAsPresent(): bool
    {
        return in_array($this, [self::Present, self::Late, self::Excused], true);
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}

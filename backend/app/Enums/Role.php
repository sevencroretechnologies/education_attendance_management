<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case InstitutionAdmin = 'institution_admin';
    case CampusAdmin = 'campus_admin';
    case Faculty = 'faculty';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::InstitutionAdmin => 'Institution Admin',
            self::CampusAdmin => 'Campus Admin',
            self::Faculty => 'Faculty',
            self::Student => 'Student',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $r) => $r->value, self::cases());
    }
}

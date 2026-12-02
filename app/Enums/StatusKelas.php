<?php

namespace App\Enums;

enum StatusKelas: string
{
    case AKTIF = 'aktif';
    case LULUS = 'lulus';

    public function label(): string
    {
        return match ($this) {
            self::AKTIF => 'Aktif',
            self::LULUS => 'Lulus',
        };
    }
}

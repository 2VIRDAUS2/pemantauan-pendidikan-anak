<?php

namespace App\Enums;

enum JenisPenilaian: string
{
    case TUGAS = 'tugas';
    case ULANGAN_HARIAN = 'ulangan_harian';
    case UTS = 'uts';
    case UAS = 'uas';

    public function label(): string
    {
        return match ($this) {
            self::TUGAS => 'Tugas',
            self::ULANGAN_HARIAN => 'Ulangan Harian',
            self::UTS => 'UTS',
            self::UAS => 'UAS',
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

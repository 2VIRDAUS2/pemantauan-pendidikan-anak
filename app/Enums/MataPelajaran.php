<?php

namespace App\Enums;

enum MataPelajaran: string
{
    case MATEMATIKA = 'Matematika';
    case BAHASA_INDONESIA = 'Bahasa Indonesia';
    case BAHASA_INGGRIS = 'Bahasa Inggris';
    case IPA = 'IPA';
    case IPS = 'IPS';
    case PKN = 'PKN';
    case PJOK = 'PJOK';
    case SBDP = 'SBdP';
    case AGAMA = 'Agama';

    public function label(): string
    {
        return $this->value;
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

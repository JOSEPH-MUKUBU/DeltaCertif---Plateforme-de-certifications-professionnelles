<?php

namespace App\Enum;

enum StatutEnum: string
{
    case BROUILLON = 'BROUILLON';
    case PUBLIE = 'PUBLIE';
    case ARCHIVE = 'ARCHIVE';

    public function getLabel(): string
    {
        return match ($this) {
            self::BROUILLON => 'Brouillon',
            self::PUBLIE => 'Publié',
            self::ARCHIVE => 'Archivé',
        };
    }
}

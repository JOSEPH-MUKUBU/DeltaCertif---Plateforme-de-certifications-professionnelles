<?php

namespace App\Enum;

enum CategorieEnum: string
{
    case CLOUD = 'CLOUD';
    case DATA = 'DATA';
    case DEV = 'DEV';
    case SECURITE = 'SECURITE';
    case MARKETING = 'MARKETING';
    case IA = 'IA';
    case AUTRE = 'AUTRE';

    public function getLabel(): string
    {
        return match ($this) {
            self::CLOUD => 'Cloud Computing',
            self::DATA => 'Data & Analytics',
            self::DEV => 'Développement',
            self::SECURITE => 'Cybersécurité',
            self::MARKETING => 'Marketing Digital',
            self::IA => 'Intelligence Artificielle',
            self::AUTRE => 'Autre',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::CLOUD => 'CLD',
            self::DATA => 'DAT',
            self::DEV => 'DEV',
            self::SECURITE => 'SEC',
            self::MARKETING => 'MKT',
            self::IA => 'AI',
            self::AUTRE => 'GEN',
        };
    }
}

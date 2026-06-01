<?php

namespace App\Enum;

enum NiveauEnum: string
{
    case DEBUTANT = 'DEBUTANT';
    case INTERMEDIAIRE = 'INTERMEDIAIRE';
    case AVANCE = 'AVANCE';
    case EXPERT = 'EXPERT';

    public function getLabel(): string
    {
        return match ($this) {
            self::DEBUTANT => 'Débutant',
            self::INTERMEDIAIRE => 'Intermédiaire',
            self::AVANCE => 'Avancé',
            self::EXPERT => 'Expert',
        };
    }

    public function getBadgeClass(): string
    {
        return match ($this) {
            self::DEBUTANT => 'badge-debutant',
            self::INTERMEDIAIRE => 'badge-intermediaire',
            self::AVANCE => 'badge-avance',
            self::EXPERT => 'badge-expert',
        };
    }

    public function getOrder(): int
    {
        return match ($this) {
            self::DEBUTANT => 1,
            self::INTERMEDIAIRE => 2,
            self::AVANCE => 3,
            self::EXPERT => 4,
        };
    }
}

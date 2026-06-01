<?php

namespace App\Enum;

enum TypeExamenEnum: string
{
    case BLANC = 'BLANC';
    case COMPLET = 'COMPLET';

    public function getLabel(): string
    {
        return match ($this) {
            self::BLANC => 'Examen blanc (gratuit)',
            self::COMPLET => 'Examen complet (payant)',
        };
    }

    public function isFree(): bool
    {
        return $this === self::BLANC;
    }

    public function estGratuit(): bool
    {
        return $this->isFree();
    }
}

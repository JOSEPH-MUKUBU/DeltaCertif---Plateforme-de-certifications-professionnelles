<?php

namespace App\Enum;

enum TypeEvenementEnum: string
{
    case WEBINAIRE_LIVE = 'WEBINAIRE_LIVE';
    case ATELIER = 'ATELIER';
    case QA = 'QA';
    case NETWORKING = 'NETWORKING';

    public function getLabel(): string
    {
        return match ($this) {
            self::WEBINAIRE_LIVE => 'Webinaire en direct',
            self::ATELIER => 'Atelier pratique',
            self::QA => 'Session Q&A',
            self::NETWORKING => 'Networking',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::WEBINAIRE_LIVE => 'WEB',
            self::ATELIER => 'ATL',
            self::QA => 'QNA',
            self::NETWORKING => 'NET',
        };
    }
}

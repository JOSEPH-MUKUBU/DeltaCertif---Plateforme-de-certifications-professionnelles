<?php

namespace App\Enum;

enum LangueEnum: string
{
    case FR = 'FR';
    case EN = 'EN';
    case ES = 'ES';
    case DE = 'DE';
    case MULTI = 'MULTI';

    public function getLabel(): string
    {
        return match ($this) {
            self::FR => 'Français',
            self::EN => 'English',
            self::ES => 'Español',
            self::DE => 'Deutsch',
            self::MULTI => 'Multilingue',
        };
    }

    public function getFlag(): string
    {
        return match ($this) {
            self::FR => 'FR',
            self::EN => 'EN',
            self::ES => 'ES',
            self::DE => 'DE',
            self::MULTI => 'INTL',
        };
    }
}

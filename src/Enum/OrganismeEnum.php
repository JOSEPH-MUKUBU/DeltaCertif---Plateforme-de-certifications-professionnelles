<?php

namespace App\Enum;

enum OrganismeEnum: string
{
    case GOOGLE = 'GOOGLE';
    case MICROSOFT = 'MICROSOFT';
    case AWS = 'AWS';
    case META = 'META';
    case IBM = 'IBM';
    case AUTRE = 'AUTRE';

    public function getLabel(): string
    {
        return match ($this) {
            self::GOOGLE => 'Google',
            self::MICROSOFT => 'Microsoft',
            self::AWS => 'Amazon Web Services',
            self::META => 'Meta',
            self::IBM => 'IBM',
            self::AUTRE => 'Autre',
        };
    }

    public function getBadgeClass(): string
    {
        return match ($this) {
            self::GOOGLE => 'badge-google',
            self::MICROSOFT => 'badge-microsoft',
            self::AWS => 'badge-aws',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}

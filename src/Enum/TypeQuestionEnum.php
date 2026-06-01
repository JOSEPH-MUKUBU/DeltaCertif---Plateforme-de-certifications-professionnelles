<?php

namespace App\Enum;

enum TypeQuestionEnum: string
{
    case QCM_SIMPLE = 'QCM_SIMPLE';
    case QCM_MULTIPLE = 'QCM_MULTIPLE';
    case VRAI_FAUX = 'VRAI_FAUX';

    public function getLabel(): string
    {
        return match ($this) {
            self::QCM_SIMPLE => 'QCM Simple (une seule réponse)',
            self::QCM_MULTIPLE => 'QCM Multiple (plusieurs réponses)',
            self::VRAI_FAUX => 'Vrai / Faux',
        };
    }
}

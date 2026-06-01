<?php

namespace App\Controller\Admin;

use App\Entity\Examen;
use App\Enum\TypeExamenEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ExamenCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Examen::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            AssociationField::new('user')
                ->autocomplete()
                ->setRequired(true),

            AssociationField::new('certification')
                ->autocomplete()
                ->setRequired(true),

            ChoiceField::new('type')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), TypeExamenEnum::cases()),
                    array_map(fn($e) => $e->value, TypeExamenEnum::cases())
                ))
                ->setRequired(true),

            NumberField::new('score')
                ->setHelp('Score en pourcentage')
                ->hideOnIndex(),

            IntegerField::new('dureeTotaleMinutes')->hideOnIndex(),

            BooleanField::new('termine')
                ->setLabel('Examen terminé'),

            TextField::new('ipAddress')->onlyOnDetail(),
            TextField::new('userAgent')->onlyOnDetail(),

            AssociationField::new('payment')
                ->autocomplete()
                ->hideOnIndex(),

            DateTimeField::new('createdAt')->hideOnForm(),
        ];
    }
}

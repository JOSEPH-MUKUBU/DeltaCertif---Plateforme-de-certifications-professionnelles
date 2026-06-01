<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Enum\TypeEvenementEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

class EvenementCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Evenement::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('titre')->setRequired(true),
            ChoiceField::new('type')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), TypeEvenementEnum::cases()),
                    array_map(fn($e) => $e, TypeEvenementEnum::cases())
                ))
                ->setRequired(true),
            TextField::new('organisme')->setRequired(false),
            TextareaField::new('description')->hideOnIndex(),
            DateTimeField::new('dateDebut')->setRequired(true),
            IntegerField::new('dureeMinutes')->setRequired(true),
            IntegerField::new('nbPlaces')
                ->setHelp('0 pour illimite')
                ->setRequired(false),
            NumberField::new('prix')
                ->setHelp('0.00 pour gratuit')
                ->setRequired(true),
            UrlField::new('lienInscription')->hideOnIndex(),
            TextField::new('visuel')->hideOnIndex(),
            BooleanField::new('publie')->setLabel('Publie'),
            DateTimeField::new('createdAt')->hideOnForm(),
            DateTimeField::new('updatedAt')->hideOnForm(),
        ];
    }
}

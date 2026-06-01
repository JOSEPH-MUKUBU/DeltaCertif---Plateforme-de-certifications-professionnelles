<?php

namespace App\Controller\Admin;

use App\Entity\Rating;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

class RatingCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Rating::class;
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

            IntegerField::new('note')
                ->setHelp('De 1 à 5 étoiles')
                ->setRequired(true),

            TextareaField::new('commentaire')
                ->hideOnIndex(),

            BooleanField::new('estModere')
                ->setLabel('Avis modéré')
                ->setHelp('Cocher pour valider l\'affichage public'),

            DateTimeField::new('createdAt')->hideOnForm(),
        ];
    }
}

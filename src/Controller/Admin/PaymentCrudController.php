<?php

namespace App\Controller\Admin;

use App\Entity\Payment;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PaymentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Payment::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            AssociationField::new('user')
                ->autocomplete()
                ->setRequired(true),

            MoneyField::new('montant')
                ->setCurrency('EUR')
                ->setRequired(true),

            ChoiceField::new('statut')
                ->setChoices([
                    'En attente' => 'pending',
                    'Réussi' => 'succeeded',
                    'Échoué' => 'failed',
                    'Remboursé' => 'refunded',
                ])
                ->setRequired(true),

            TextField::new('stripeSessionId')->hideOnIndex(),
            TextField::new('stripePaymentIntentId')->hideOnIndex(),

            TextField::new('metadata')
                ->setHelp('Format JSON')
                ->hideOnIndex(),

            AssociationField::new('examen')
                ->autocomplete()
                ->hideOnIndex(),

            DateTimeField::new('createdAt')->hideOnForm(),
        ];
    }
}

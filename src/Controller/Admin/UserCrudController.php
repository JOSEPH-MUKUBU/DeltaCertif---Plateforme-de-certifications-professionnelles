<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            EmailField::new('email')->setRequired(true),
            TextField::new('prenom'),
            TextField::new('nom'),

            ArrayField::new('roles')
                ->setHelp('Roles: ROLE_USER, ROLE_ADMIN'),

            BooleanField::new('isEmailVerified')
                ->setLabel('Email verifie'),

            BooleanField::new('isTwoFactorEnabled')
                ->setLabel('2FA active')
                ->onlyOnDetail(),

            TextField::new('googleId')->onlyOnDetail(),
            TextField::new('linkedinId')->onlyOnDetail(),
            TextField::new('githubId')->onlyOnDetail(),

            DateTimeField::new('createdAt')->hideOnForm(),
            DateTimeField::new('updatedAt')->hideOnForm(),
        ];
    }
}

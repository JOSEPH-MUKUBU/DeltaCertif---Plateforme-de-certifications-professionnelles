<?php

namespace App\Controller\Admin;

use App\Entity\Certification;
use App\Enum\CategorieEnum;
use App\Enum\LangueEnum;
use App\Enum\NiveauEnum;
use App\Enum\OrganismeEnum;
use App\Enum\StatutEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use App\Service\FileUploader;

class CertificationCrudController extends AbstractCrudController
{
    public function __construct(private FileUploader $fileUploader)
    {
    }

    public static function getEntityFqcn(): string
    {
        return Certification::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('nom')->setRequired(true),
            SlugField::new('slug')->setTargetFieldName('nom'),

            ImageField::new('image')
                ->setBasePath('uploads/certifications')
                ->setUploadDir('public/uploads/certifications')
                ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
                ->setRequired(false),

            ChoiceField::new('organisme')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), OrganismeEnum::cases()),
                    array_map(fn($e) => $e->value, OrganismeEnum::cases())
                ))
                ->setRequired(true),

            ChoiceField::new('niveau')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), NiveauEnum::cases()),
                    array_map(fn($e) => $e->value, NiveauEnum::cases())
                ))
                ->setRequired(true),

            ChoiceField::new('categorie')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), CategorieEnum::cases()),
                    array_map(fn($e) => $e->value, CategorieEnum::cases())
                ))
                ->setRequired(true),

            ChoiceField::new('langue')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), LangueEnum::cases()),
                    array_map(fn($e) => $e->value, LangueEnum::cases())
                ))
                ->setRequired(true),

            ChoiceField::new('statut')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), StatutEnum::cases()),
                    array_map(fn($e) => $e->value, StatutEnum::cases())
                ))
                ->setRequired(true),

            TextareaField::new('description')->hideOnIndex(),
            TextareaField::new('prerequis')->hideOnIndex(),

            UrlField::new('lienOfficiel'),
            UrlField::new('lienBon')->hideOnIndex(),

            IntegerField::new('dureeValiditeMois')->setHelp('0 pour une validité à vie'),
            NumberField::new('prixOriginal')->setHelp('Prix si payant ailleurs'),

            IntegerField::new('nbVues')->onlyOnDetail(),
            NumberField::new('averageRating')->onlyOnDetail(),
            IntegerField::new('ratingCount')->onlyOnDetail(),
            IntegerField::new('favoriteCount')->onlyOnDetail(),

            DateTimeField::new('publishedAt'),
            DateTimeField::new('createdAt')->hideOnForm(),
            DateTimeField::new('updatedAt')->hideOnForm(),

            AssociationField::new('etapes')->onlyOnDetail(),
            AssociationField::new('questions')->onlyOnDetail(),
        ];
    }
}

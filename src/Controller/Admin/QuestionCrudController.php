<?php

namespace App\Controller\Admin;

use App\Entity\Question;
use App\Enum\TypeQuestionEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class QuestionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Question::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            AssociationField::new('certification')
                ->setRequired(true)
                ->autocomplete(),

            ChoiceField::new('type')
                ->setChoices(array_combine(
                    array_map(fn($e) => $e->getLabel(), TypeQuestionEnum::cases()),
                    array_map(fn($e) => $e->value, TypeQuestionEnum::cases())
                ))
                ->setRequired(true),

            TextareaField::new('question')
                ->setRequired(true)
                ->setHelp('La question à poser'),

            TextField::new('options')
                ->setHelp('Format JSON: {"A": "Réponse A", "B": "Réponse B"}')
                ->hideOnIndex(),

            TextField::new('bonnesReponses')
                ->setHelp('Format JSON: ["A"] pour simple, ["A", "B"] pour multiple')
                ->hideOnIndex(),

            TextareaField::new('explication')
                ->hideOnIndex()
                ->setHelp('Explication de la bonne réponse'),

            IntegerField::new('difficulte')
                ->setHelp('De 1 (facile) à 10 (difficile)')
                ->setRequired(false),

            BooleanField::new('valideParAdmin')
                ->setHelp('Question validée par un administrateur'),
        ];
    }
}

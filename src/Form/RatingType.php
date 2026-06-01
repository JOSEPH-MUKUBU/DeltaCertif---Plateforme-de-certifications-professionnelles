<?php

namespace App\Form;

use App\Entity\Rating;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RatingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('note', ChoiceType::class, [
                'choices' => [
                    'Excellent (5/5)' => 5,
                    'Très bien (4/5)' => 4,
                    'Bien (3/5)' => 3,
                    'Moyen (2/5)' => 2,
                    'Insuffisant (1/5)' => 1,
                ],
                'label' => 'Votre note',
                'expanded' => false, // Liste déroulante
                'multiple' => false,
                'attr' => ['class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-deltablue-500 focus:ring-deltablue-500 sm:text-sm'],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Votre avis (optionnel)',
                'required' => false,
                'attr' => [
                    'rows' => 3,
                    'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-deltablue-500 focus:ring-deltablue-500 sm:text-sm',
                    'placeholder' => 'Partagez votre expérience avec cette certification...'
                ],
                'constraints' => [
                    new Length([
                        'max' => 1000,
                        'maxMessage' => 'Votre commentaire ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Rating::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\User;
// <--- IMPORTANT : Import du formulaire Adresse
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType; // <--- IMPORTANT : Import de CollectionType
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, ['label' => 'Nom de famille'])

            ->add('firstname', TextType::class, ['label' => 'Prénom'])

            ->add('email', EmailType::class, ['label' => 'Adresse E-mail'])

            ->add('phone', TelType::class, ['label' => 'Numéro de téléphone', 'required' => false])

            ->add('datebirth', DateType::class, ['label' => 'Date de naissance', 'widget' => 'single_text'])

            ->add('study', TextType::class, ['label' => 'Études / Diplôme', 'required' => false])

            ->add('nationality', TextType::class, ['label' => 'Nationalité', 'required' => false])

            ->add('gender', ChoiceType::class, [
                'label' => 'Genre',
                'choices' => ['Homme' => 'Homme', 'Femme' => 'Femme', 'Autre' => 'Autre'],
                'expanded' => false,
            ])

            ->add('addresses', CollectionType::class, [
                'entry_type' => AdressType::class,
                'entry_options' => ['label' => false],
                'label' => false,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}

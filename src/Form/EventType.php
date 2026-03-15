<?php

namespace App\Form;

use App\Entity\Event;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Positive;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de l\'événement',
                'attr' => ['min' => (new \DateTime())->format('Y-m-d')],
                'constraints' => [
                    new GreaterThanOrEqual(['value' => 'today', 'message' => 'Pas de date dans le passé.']),
                ],
            ])
            ->add('maxNumberRegistration', IntegerType::class, [
                'label' => 'Participants max',
                'attr' => ['min' => 1],
                'constraints' => [
                    new Positive(['message' => 'Au moins 1 participant.']),
                ],
            ])

            ->add('location', AdressType::class, [
                'label' => 'Lieu de l\'événement',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}

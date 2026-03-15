<?php

namespace App\Form;

use App\Entity\Interest;
use App\Entity\Language;
use App\Entity\User;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class TrouveBuddyType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => false,
            ])
            ->add('language', EntityType::class, [
                'class' => Language::class,
                'multiple' => true,
                'expanded' => false,
                'choice_label' => 'name',
                'required' => false,
                'query_builder' => function (EntityRepository $entityRepository) {
                    return $entityRepository->createQueryBuilder('l')
                        ->orderBy('l.name', 'ASC');
                },
            ])
            ->add('interest', EntityType::class, [
                'class' => Interest::class,
                'multiple' => true,
                'expanded' => false,
                'label' => false,
                'choice_label' => 'name',
                'required' => false,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('i')
                        ->orderBy('i.name', 'ASC');
                },
            ])
            ->add('study', EntityType::class, [
                'class' => User::class,
                'multiple' => false,
                'choice_label' => 'study',
                'required' => false,
                'placeholder' => 'Non précisé',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('u')
                            ->groupBy('u.study')
                            ->orderBy('u.study', 'ASC');
                },
            ])
            ->add('save', SubmitType::class, [
                'attr' => ['class' => 'btn-login'],
            ])
        ;
    }
}

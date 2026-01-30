<?php

namespace App\Form;

use App\Entity\Work;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class WorkType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('posteUrl', null, [
                'label' => 'Affiche  '
            ])
            ->add('type', ChoiceType::class,[
                'choices' => [
                    'Film' => 'Movie',
                    'Série TV' => 'Show'
                ],
                'placeholder' => 'Choisissez le type'
            ])
            ->add('releaseYear')
            ->add('description')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Work::class,
        ]);
    }
}

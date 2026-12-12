<?php

namespace App\Form;

use App\Entity\Voiture;
use App\Entity\carburant;
use App\Entity\marques;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('model')
            ->add('km')
            ->add('prix')
            ->add('nbr_proprietaire')
            ->add('cylindre')
            ->add('puissance')
            ->add('annee_circu')
            ->add('transmission')
            ->add('description')
            ->add('option_txt')
            ->add('marque', EntityType::class, [
                'class' => marques::class,
                'choice_label' => 'nom',
            ])
            ->add('carburant', EntityType::class, [
                'class' => carburant::class,
                'choice_label' => 'nom',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}

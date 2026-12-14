<?php

namespace App\Form;

use App\Entity\Carburant;
use App\Entity\Marques;
use App\Entity\Voiture;
use App\Form\ImageType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;

class VoitureType extends ApplicationType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('model',null,
            $this->getConfiguration("modèle", "exemple: 500"))
            ->add('km', null,
            $this->getConfiguration("kilométrage","exemple: 18 000km"))
            ->add('prix', null,
            $this->getConfiguration('prix','exemple: 11 500'))
            ->add('nbr_proprietaire', null,
            $this->getConfiguration("nombre de propriétaires", "exemple: 3"))
            ->add('cylindre', null,
            $this->getConfiguration("cylindrée", "exemple: 2.5 "))
            ->add('puissance', null,
            $this->getConfiguration("puissance", "exemple: 80"))
            ->add('annee_circu', null,
            $this->getConfiguration("date de mise en circulation", ""))
            ->add('transmission', null,
            $this->getConfiguration("transmission", "exemple: automatique"))
            ->add('description', null,
            $this->getConfiguration("description", ""))
            ->add('option_txt', null,
            $this->getConfiguration("options","exemple: écran tactile"))
            ->add('marque', EntityType::class, [
                'class' => Marques::class,
                'choice_label' => 'nom',
            ])
            ->add('carburant', EntityType::class, [
                'class' => Carburant::class,
                'choice_label' => 'nom',
            ])
            ->add('cover', UrlType::class, 
            $this->getConfiguration("Url de l'image de couverture", "Donnez l'adresse de l'image"))  
            ->add("images", CollectionType::class, [
            'label' => false,
            "entry_type" => ImageType::class,
            "allow_add" => true, // permet d'ajouter des éléments et surtout d'avoir data_prototype comme attribut
            "allow_delete" => true // permet de supprimer une entrée pour l'édition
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

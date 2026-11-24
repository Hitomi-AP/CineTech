<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Movie;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Titre', TextType::class, ['label' => 'Nom du film'])
            ->add('Synopsis', TextareaType::class, ['label' => 'Synonpsis sur film'])
            ->add('Duree', IntegerType::class, ['label' => 'Durée du film'])
            ->add('Date_de_sortie', DateType::class, ['label' => 'Sortie du film'])
            ->add('Note_presse', NumberType::class, ['label' => 'Note du film'])
            ->add('Affiche', UrlType::class, ['label' => 'Image du film (url)'])
            ->add('slug')
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir une catégorie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Movie::class,
        ]);
    }
}

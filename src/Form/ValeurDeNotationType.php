<?php

namespace App\Form;

use App\Entity\ValeurDeNotation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ValeurDeNotationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Nom de la valeur de notation
            ->add('label', TextType::class, [
                'label' => 'Nom de la couleur',
            ])

            // Nombre de points associés
            ->add('points', IntegerType::class, [
                'label' => 'Nombre de points',
            ])

            // Couleur de la valeur
            ->add('couleur', ColorType::class, [
                'label' => 'Couleur',
            ])

            // Ordre d'affichage
            ->add('ordreAffichage', IntegerType::class, [
                'label' => "Ordre d'affichage",
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ValeurDeNotation::class,
        ]);
    }
}

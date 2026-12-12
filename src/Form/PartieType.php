<?php

namespace App\Form;

use App\Entity\Partie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PartieType extends AbstractType
{
    // Construction du formulaire de création d'une partie
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Nom de la partie
            ->add('nom', TextType::class, [
                'label' => 'Nom de la partie',
            ])

            // Description facultative
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])

            // Nombre total de cibles
            ->add('nombreDeCibles', IntegerType::class, [
                'label' => 'Nombre de cibles',
            ])

            // Nombre de flèches à tirer sur chaque cible
            ->add('flechesParCible', IntegerType::class, [
                'label' => 'Nombre de flèches par cible',
            ])
        ;
    }

    // Association du formulaire avec l'entité Partie
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Partie::class,
        ]);
    }
}

/*namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PartieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('field_name')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}*/

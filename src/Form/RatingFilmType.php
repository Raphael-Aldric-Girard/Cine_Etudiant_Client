<?php

namespace App\Form;

use App\Entity\Historique;
use App\Entity\MovieLover;
use App\Entity\Rating;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class RatingFilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('commentaire')
            ->add('rating', IntegerType::class, [
                'label'=> 'Note (1 à 20)',
                'attr'=>[
                    'min'=> 1,
                    'max'=>20,
                ]
            ]
            )
            ->add('id_MovieLover', EntityType::class, [
                'class' => MovieLover::class,
                'choice_label' => 'id',
            ])
            ->add('date_histo', EntityType::class, [
                'class' => Historique::class,
                'choice_label' => 'id',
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

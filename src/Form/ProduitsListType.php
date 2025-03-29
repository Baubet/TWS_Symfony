<?php

namespace App\Form;

use App\Entity\Pays;
use App\Entity\Produits;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProduitsListType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('produit_id', HiddenType::class)
            ->add('quantite', ChoiceType::class, [
                'choices' => $options['quantite_choices'],
                'placeholder' => false,
                'data' => 0,
                'label' => false])
            /*->add('submit', SubmitType::class, [
                'label' => 'Modifier'
            ])*/;
    }

    public function configureOptions(\Symfony\Component\OptionsResolver\OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'quantite_choices' => [],
        ]);
    }
}

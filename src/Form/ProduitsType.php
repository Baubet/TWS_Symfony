<?php

namespace App\Form;

use App\Entity\Pays;
use App\Entity\Produits;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProduitsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('libelle', null, [
                'label' => 'Libellé :  ',])
            ->add('prix', null, [
                'label' => 'Prix :     ',])
            ->add('quantite', null, [
                'label' => 'Quantité : ',])
            /*->add('pays', EntityType::class, [
                'class' => Pays::class,
                'choice_label' => 'nom',      // on affiche le nom
                'multiple' => false,         // sélection unique
                'expanded' => false,        // false = liste déroulante (select)
            ])*/
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produits::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoginType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name')
            ->add('email')
            ->add('Prenom')
            ->add('Telephone')
            ->add('Adresse')
            ->add('Ville')
            ->add('CodePostal')
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('Roles')
            ->add('Password')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\Payment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('method', ChoiceType::class, [
                'label' => 'Payment Method',
                'choices' => [
                    'Credit Card' => 'credit_card',
                    'PayPal' => 'paypal',
                    'Cash on Delivery' => 'cash',
                ],
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Select a payment method',
            ])
            ->add('cardNumber', TextType::class, [
                'label' => 'Card Number',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '1234 5678 9012 3456',
                    'data-payment-method' => 'credit_card'
                ]
            ])
            ->add('expiryDate', TextType::class, [
                'label' => 'Expiry Date',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'MM/YY',
                    'data-payment-method' => 'credit_card'
                ]
            ])
            ->add('cvv', TextType::class, [
                'label' => 'CVV',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '123',
                    'data-payment-method' => 'credit_card'
                ]
            ])
            ->add('cardHolderName', TextType::class, [
                'label' => 'Cardholder Name',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'John Doe',
                    'data-payment-method' => 'credit_card'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Payment::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\Car;
use App\Entity\Category;
use App\Entity\Location;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('brand')
            ->add('model')
            ->add('registrationNumber')
            ->add('year')
            ->add('gearbox', ChoiceType::class, [
                'choices' => [
                    'Automatic' => 'Automatic',
                    'Manual'    => 'Manual',
                ],
                'placeholder' => 'Choose gearbox',
            ])
            ->add('fuel', ChoiceType::class, [
                'choices' => [
                    'Petrol' => 'Petrol',
                    'Diesel' => 'Diesel',
                    'Hybrid' => 'Hybrid',
                    'Electric' => 'Electric',
                ],
                'placeholder' => 'Choose fuel',
            ])
            ->add('seats')
            ->add('pricePerDay', MoneyType::class, [
                'currency' => 'MAD',
            ])
            ->add('image')
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'Available'   => 'available',
                    'Unavailable' => 'unavailable',
                ],
                'placeholder' => 'Choose status',
            ])
            ->add('category', EntityType::class, [
                'class'        => Category::class,
                'choice_label' => 'name',   // more readable than id
                'placeholder'  => 'Choose category',
            ])
            ->add('location', EntityType::class, [
                'class'        => Location::class,
                'choice_label' => 'name',
                'placeholder'  => 'Choose location',
                'required'     => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Car::class,
        ]);
    }
}
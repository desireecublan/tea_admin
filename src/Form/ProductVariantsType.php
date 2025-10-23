<?php

namespace App\Form;

use App\Entity\ProductVariants;
use App\Entity\Products;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductVariantsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('teaForms', ChoiceType::class, [
                'choices' => [
                    'Loose Leaf' => 'loose leaf',
                    'Tea Bags' => 'tea bags',
                    'Powder' => 'powder',
                ],
                'placeholder' => 'Choose or enter a tea form',
                'required' => false,
                'attr' => ['list' => 'teaFormsList'],
            ])
            ->add('blendType', ChoiceType::class, [
                'choices' => [
                    'Original Blend' => 'original blend',
                    'Traditional Blend' => 'traditional blend',
                    'Premium Blend' => 'premium blend',
                    'Custom Blend' => 'custom blend',
                ],
                'placeholder' => 'Choose or enter a blend type',
                'required' => false,
                'attr' => ['list' => 'blendTypeList'],
            ])
            ->add('unit', ChoiceType::class, [
                'choices' => [
                    'Grams' => 'grams',
                    'Pieces' => 'pieces',
                ],
                'placeholder' => 'Choose or enter a unit',
                'required' => true,
                'attr' => ['list' => 'unitList'],
            ])
            ->add('quantityPerUnit', ChoiceType::class, [
                'choices' => [
                    '25' => 25,
                    '50' => 50,
                    '75' => 75,
                    '100' => 100,
                ],
                'placeholder' => 'Choose or enter quantity',
                'required' => true,
                'attr' => ['list' => 'quantityList'],
            ])
            ->add('price')
            ->add('product', EntityType::class, [
                'class' => Products::class,
                'choice_label' => 'name',
            ])
        ;

        // Add form event listener to automatically set unit based on teaForms
        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
            $data = $event->getData();
            $form = $event->getForm();

            if (isset($data['teaForms'])) {
                $teaForms = strtolower(trim($data['teaForms']));
                if ($teaForms === 'loose leaf' || $teaForms === 'powder') {
                    $data['unit'] = 'grams';
                } elseif ($teaForms === 'tea bags') {
                    $data['unit'] = 'pieces';
                }
                // For custom tea forms, keep the unit as is or set a default if not provided
                elseif (!isset($data['unit']) || empty($data['unit'])) {
                    $data['unit'] = 'grams'; // Default to grams for custom forms
                }

                $event->setData($data);
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProductVariants::class,
        ]);
    }
}

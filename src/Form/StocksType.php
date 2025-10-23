<?php

namespace App\Form;

use App\Entity\ProductVariants;
use App\Entity\Stocks;
use App\Entity\Supplier;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StocksType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('productVariant', EntityType::class, [
                'class' => ProductVariants::class,
                'choice_label' => function ($productVariant) {
                    return $productVariant->getProduct()->getName() . ' - ' . $productVariant->getTeaForms() . ' (' . $productVariant->getQuantityPerUnit() . ' ' . $productVariant->getUnit() . ')';
                },
                'choice_attr' => function ($productVariant) {
                    return [
                        'data-unit' => $productVariant->getUnit(),
                        'data-quantity' => $productVariant->getQuantityPerUnit(),
                        'data-price' => $productVariant->getPrice(),
                        'data-supplier-id' => $productVariant->getProduct()->getSupplier() ? $productVariant->getProduct()->getSupplier()->getId() : '',
                    ];
                },
            ])
            ->add('supplier', EntityType::class, [
                'class' => Supplier::class,
                'choice_label' => 'name',
            ])

            ->add('quantity')
            ->add('unitCost', null, [
                'attr' => ['readonly' => true],
            ])
            ->add('dateReceived', null, [
                'widget' => 'single_text'
            ])
            ->add('expiryDate', null, [
                'widget' => 'single_text'
            ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'Available' => 'Available',
                    'Low Stock' => 'Low Stock',
                    'Out of Stock' => 'Out of Stock',
                    'Pending Delivery' => 'Pending Delivery',
                    'Expired' => 'Expired',
                    'Damaged' => 'Damaged',
                    'Reserved' => 'Reserved',
                    'Discontinued' => 'Discontinued',
                ],
                'placeholder' => 'Select Status',
            ])
        ;

        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            $data = $event->getData();

            $dateReceived = $data->getDateReceived();
            $expiryDate = $data->getExpiryDate();

            if ($dateReceived && $expiryDate && $dateReceived > $expiryDate) {
                $form->get('dateReceived')->addError(new FormError('Date received cannot be after expiry date.'));
            }

            // Set unitCost from productVariant's price
            if ($data->getProductVariant()) {
                $data->setUnitCost($data->getProductVariant()->getPrice());
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Stocks::class,
        ]);
    }
}

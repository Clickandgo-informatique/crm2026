<?php

namespace App\Admin\Geography\Form;

use App\Admin\Geography\Entity\Country;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CountryType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class' => Country::class,
            'choice_label' => 'name',
            'choice_translation_domain' => false,
            'placeholder' => 'Sélectionner un pays',
            'required' => false,
            'query_builder' => static function (EntityRepository $repository) {
                return $repository->createQueryBuilder('country')
                    ->andWhere('country.enabled = :enabled')
                    ->setParameter('enabled', true)
                    ->orderBy('country.sortOrder', 'ASC')
                    ->addOrderBy('country.name', 'ASC');
            },
            'choice_attr' => static function (Country $country): array {
                return [
                    'data-iso2' => $country->getIsoCode2(),
                    'data-iso3' => $country->getIsoCode3(),
                    'data-native-name' => $country->getNativeName() ?? '',
                    'data-flag' => $country->getFlag() ?? '',
                ];
            },
        ]);
    }

    public function getParent(): string
    {
        return EntityType::class;
    }
}

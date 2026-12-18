<?php

declare(strict_types=1);

namespace App\Admin\Geography\Repository;

use App\Admin\Geography\Entity\Country;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Country>
 */
class CountryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Country::class);
    }

    /**
     * @return Country[]
     */
    public function findEnabledOrdered(): array
    {
        return $this->createQueryBuilder('country')
            ->andWhere('country.enabled = :enabled')
            ->setParameter('enabled', true)
            ->orderBy('country.sortOrder', 'ASC')
            ->addOrderBy('country.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findEnabledByIsoCode(string $isoCode): ?Country
    {
        return $this->createQueryBuilder('country')
            ->andWhere('country.enabled = :enabled')
            ->andWhere('country.isoCode2 = :isoCode OR country.isoCode3 = :isoCode')
            ->setParameter('enabled', true)
            ->setParameter('isoCode', strtoupper(trim($isoCode)))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return Country[]
     */
    public function searchEnabled(string $term, int $limit = 20): array
    {
        $term = mb_strtolower(trim($term));

        if ($term === '') {
            return [];
        }

        return $this->createQueryBuilder('country')
            ->andWhere('country.enabled = :enabled')
            ->andWhere(
                'LOWER(country.name) LIKE :term
                OR LOWER(country.nativeName) LIKE :term
                OR LOWER(country.isoCode2) LIKE :term
                OR LOWER(country.isoCode3) LIKE :term
                OR country.numericCode LIKE :term'
            )
            ->setParameter('enabled', true)
            ->setParameter('term', '%' . $term . '%')
            ->orderBy('country.sortOrder', 'ASC')
            ->addOrderBy('country.name', 'ASC')
            ->setMaxResults(max(1, $limit))
            ->getQuery()
            ->getResult();
    }
}

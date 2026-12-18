<?php

declare(strict_types=1);

namespace App\Admin\Geography\Repository;

use App\Admin\Geography\Entity\Country;
use App\Admin\Geography\Entity\TimeZone;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TimeZone>
 */
class TimeZoneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TimeZone::class);
    }

    /**
     * @return TimeZone[]
     */
    public function findEnabledCanonicalByCountry(Country $country): array
    {
        return $this->createQueryBuilder('timeZone')
            ->innerJoin('timeZone.countries', 'country')
            ->andWhere('country = :country')
            ->andWhere('timeZone.enabled = :enabled')
            ->andWhere('timeZone.canonicalName IS NOT NULL')
            ->setParameter('country', $country)
            ->setParameter('enabled', true)
            ->orderBy('timeZone.label', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findEnabledByName(string $name): ?TimeZone
    {
        return $this->createQueryBuilder('timeZone')
            ->andWhere('timeZone.name = :name')
            ->andWhere('timeZone.enabled = :enabled')
            ->setParameter('name', trim($name))
            ->setParameter('enabled', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return TimeZone[]
     */
    public function findAllEnabledCanonical(): array
    {
        return $this->createQueryBuilder('timeZone')
            ->andWhere('timeZone.enabled = :enabled')
            ->andWhere('timeZone.canonicalName IS NOT NULL')
            ->setParameter('enabled', true)
            ->orderBy('timeZone.label', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

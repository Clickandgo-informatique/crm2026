<?php

namespace App\Repository;

use App\Entity\Establishment;
use App\Entity\Organization;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EstablishmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Establishment::class);
    }

    /**
     * Retourne tous les établissements d'une organisation.
     * Les établissements fermés sont conservés.
     */
    public function findByOrganization(
        Tenant $tenant,
        Organization $organization
    ): array {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('o = :organization')
            ->andWhere('o.tenant = :tenant')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $tenant)
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les établissements actifs d'une organisation.
     */
    public function findActiveByOrganization(
        Tenant $tenant,
        Organization $organization
    ): array {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('o = :organization')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('e.active = :active')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $tenant)
            ->setParameter('active', true)
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche un établissement par SIRET dans un tenant.
     */
    public function findBySiret(
        Tenant $tenant,
        string $siret
    ): ?Establishment {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('e.siret = :siret')
            ->setParameter('tenant', $tenant)
            ->setParameter('siret', trim($siret))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche le siège social actif d'une organisation.
     */
    public function findHeadOffice(
        Tenant $tenant,
        Organization $organization
    ): ?Establishment {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('o = :organization')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('e.headOffice = :headOffice')
            ->andWhere('e.active = :active')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $tenant)
            ->setParameter('headOffice', true)
            ->setParameter('active', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche les établissements par nom.
     */
    public function searchByName(Tenant $tenant, string $search): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('LOWER(e.name) LIKE LOWER(:search)')
            ->setParameter('tenant', $tenant)
            ->setParameter('search', '%' . trim($search) . '%')
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
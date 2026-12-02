<?php

namespace App\Repository;

use App\Entity\Organization;
use App\Entity\OrganizationMember;
use App\Entity\StaffMember;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrganizationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Organization::class);
    }

    /**
     * Retourne les organisations d'un tenant.
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('o.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les organisations par nom dans un tenant.
     */
    public function searchByName(Tenant $tenant, string $search): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('LOWER(o.name) LIKE LOWER(:search)')
            ->setParameter('tenant', $tenant)
            ->setParameter('search', '%' . trim($search) . '%')
            ->orderBy('o.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche une organisation par SIREN dans un tenant.
     */
    public function findBySiren(Tenant $tenant, string $siren): ?Organization
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('o.siren = :siren')
            ->setParameter('tenant', $tenant)
            ->setParameter('siren', trim($siren))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche une organisation avec ses collaborateurs.
     */
    public function findWithStaffMembers(
        Tenant $tenant,
        int $organizationId
    ): ?Organization {
        return $this->createQueryBuilder('o')
            ->leftJoin(
                OrganizationMember::class,
                'om',
                'WITH',
                'om.organization = o'
            )
            ->leftJoin('om.staffMember', 'sm')
            ->addSelect('om', 'sm')
            ->andWhere('o.id = :id')
            ->andWhere('o.tenant = :tenant')
            ->setParameter('id', $organizationId)
            ->setParameter('tenant', $tenant)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Retourne une organisation avec ses établissements.
     */
    public function findWithEstablishments(
        Tenant $tenant,
        int $organizationId
    ): ?Organization {
        return $this->createQueryBuilder('o')
            ->leftJoin('o.establishments', 'e')
            ->addSelect('e')
            ->andWhere('o.id = :id')
            ->andWhere('o.tenant = :tenant')
            ->setParameter('id', $organizationId)
            ->setParameter('tenant', $tenant)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche les organisations actives d'un tenant.
     */
    public function findActiveByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.tenant = :tenant')
            ->andWhere('o.active = :active')
            ->setParameter('tenant', $tenant)
            ->setParameter('active', true)
            ->orderBy('o.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
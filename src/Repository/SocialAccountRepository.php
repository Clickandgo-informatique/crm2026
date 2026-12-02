<?php

namespace App\Repository;

use App\Entity\Organization;
use App\Entity\Establishment;
use App\Entity\StaffMember;
use App\Entity\SocialAccount;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SocialAccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SocialAccount::class);
    }

    /**
     * Récupère tous les comptes sociaux d'un tenant.
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('sa.network', 'ASC')
            ->addOrderBy('sa.displayName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les comptes actifs d'un tenant.
     */
    public function findActiveByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->andWhere('sa.active = :active')
            ->setParameter('tenant', $tenant)
            ->setParameter('active', true)
            ->orderBy('sa.network', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les comptes associés à une organisation.
     */
    public function findByOrganization(Organization $organization): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->andWhere('sa.organization = :organization')
            ->setParameter('tenant', $organization->getTenant())
            ->setParameter('organization', $organization)
            ->orderBy('sa.isPrimary', 'DESC')
            ->addOrderBy('sa.network', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les comptes associés à un établissement.
     */
    public function findByEstablishment(Establishment $establishment): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->andWhere('sa.establishment = :establishment')
            ->setParameter(
                'tenant',
                $establishment->getOrganization()->getTenant()
            )
            ->setParameter('establishment', $establishment)
            ->orderBy('sa.isPrimary', 'DESC')
            ->addOrderBy('sa.network', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les comptes associés à un collaborateur.
     */
    public function findByStaffMember(StaffMember $staffMember): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->andWhere('sa.staffMember = :staffMember')
            ->setParameter('tenant', $staffMember->getTenant())
            ->setParameter('staffMember', $staffMember)
            ->orderBy('sa.isPrimary', 'DESC')
            ->addOrderBy('sa.network', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les comptes d'un réseau social donné pour un tenant.
     */
    public function findByNetwork(Tenant $tenant, string $network): array
    {
        return $this->createQueryBuilder('sa')
            ->andWhere('sa.tenant = :tenant')
            ->andWhere('sa.network = :network')
            ->setParameter('tenant', $tenant)
            ->setParameter('network', $network)
            ->orderBy('sa.displayName', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

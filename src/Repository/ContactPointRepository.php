<?php

namespace App\Repository;

use App\Entity\ContactPoint;
use App\Entity\Establishment;
use App\Entity\Organization;
use App\Entity\StaffMember;
use App\Entity\Tenant;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ContactPointRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContactPoint::class);
    }

    /**
     * Retourne les coordonnées d'un tenant.
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('cp.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les coordonnées d'une organisation.
     */
    public function findByOrganization(
        Tenant $tenant,
        Organization $organization
    ): array {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('cp.organization = :organization')
            ->setParameter('tenant', $tenant)
            ->setParameter('organization', $organization)
            ->orderBy('cp.isPrimary', 'DESC')
            ->addOrderBy('cp.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les coordonnées d'un établissement.
     */
    public function findByEstablishment(
        Tenant $tenant,
        Establishment $establishment
    ): array {
        return $this->createQueryBuilder('cp')
            ->innerJoin('cp.establishment', 'e')
            ->innerJoin('e.organization', 'o')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('e = :establishment')
            ->andWhere('o.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->setParameter('establishment', $establishment)
            ->orderBy('cp.isPrimary', 'DESC')
            ->addOrderBy('cp.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les coordonnées d'un utilisateur.
     */
    public function findByUser(Tenant $tenant, User $user): array
    {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('cp.user = :user')
            ->setParameter('tenant', $tenant)
            ->setParameter('user', $user)
            ->orderBy('cp.isPrimary', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les coordonnées d'un collaborateur.
     */
    public function findByStaffMember(
        Tenant $tenant,
        StaffMember $staffMember
    ): array {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('cp.staffMember = :staffMember')
            ->setParameter('tenant', $tenant)
            ->setParameter('staffMember', $staffMember)
            ->orderBy('cp.isPrimary', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les coordonnées par type.
     */
    public function findByType(Tenant $tenant, string $type): array
    {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('cp.type = :type')
            ->andWhere('cp.active = :active')
            ->setParameter('tenant', $tenant)
            ->setParameter('type', $type)
            ->setParameter('active', true)
            ->orderBy('cp.isPrimary', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche une coordonnée exacte dans un tenant.
     */
    public function findByValue(
        Tenant $tenant,
        string $value
    ): array {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('LOWER(cp.value) = LOWER(:value)')
            ->setParameter('tenant', $tenant)
            ->setParameter('value', trim($value))
            ->orderBy('cp.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la coordonnée principale d'une organisation pour un type donné.
     */
    public function findPrimaryByOrganizationAndType(
        Tenant $tenant,
        Organization $organization,
        string $type
    ): ?ContactPoint {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.tenant = :tenant')
            ->andWhere('cp.organization = :organization')
            ->andWhere('cp.type = :type')
            ->andWhere('cp.isPrimary = :isPrimary')
            ->andWhere('cp.active = :active')
            ->setParameter('tenant', $tenant)
            ->setParameter('organization', $organization)
            ->setParameter('type', $type)
            ->setParameter('isPrimary', true)
            ->setParameter('active', true)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
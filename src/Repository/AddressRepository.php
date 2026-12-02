<?php

namespace App\Repository;

use App\Entity\Address;
use App\Entity\Establishment;
use App\Entity\Organization;
use App\Entity\StaffMember;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository de gestion des adresses.
 *
 * Les recherches par propriétaire sont systématiquement
 * limitées au Tenant auquel celui-ci appartient.
 *
 * @extends ServiceEntityRepository<Address>
 */
class AddressRepository extends ServiceEntityRepository
{
    /**
     * Initialise le repository associé à l'entité Address.
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Address::class);
    }

    /**
     * Retourne toutes les adresses d'un Tenant.
     *
     * @return Address[]
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne uniquement les adresses actives d'un Tenant.
     *
     * @return Address[]
     */
    public function findActiveByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :active')
            ->setParameter('tenant', $tenant)
            ->setParameter('active', true)
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne toutes les adresses d'une organisation.
     *
     * @return Address[]
     */
    public function findByOrganization(Organization $organization): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.organization = :organization')
            ->andWhere('a.tenant = :tenant')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $organization->getTenant())
            ->orderBy('a.active', 'DESC')
            ->addOrderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne uniquement les adresses actives d'une organisation.
     *
     * @return Address[]
     */
    public function findActiveByOrganization(Organization $organization): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.organization = :organization')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :active')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $organization->getTenant())
            ->setParameter('active', true)
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne toutes les adresses d'un établissement.
     *
     * @return Address[]
     */
    public function findByEstablishment(Establishment $establishment): array
    {
        $organization = $establishment->getOrganization();

        if ($organization === null) {
            return [];
        }

        return $this->createQueryBuilder('a')
            ->andWhere('a.establishment = :establishment')
            ->andWhere('a.tenant = :tenant')
            ->setParameter('establishment', $establishment)
            ->setParameter('tenant', $organization->getTenant())
            ->orderBy('a.active', 'DESC')
            ->addOrderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne uniquement les adresses actives d'un établissement.
     *
     * @return Address[]
     */
    public function findActiveByEstablishment(Establishment $establishment): array
    {
        $organization = $establishment->getOrganization();

        if ($organization === null) {
            return [];
        }

        return $this->createQueryBuilder('a')
            ->andWhere('a.establishment = :establishment')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :active')
            ->setParameter('establishment', $establishment)
            ->setParameter('tenant', $organization->getTenant())
            ->setParameter('active', true)
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne toutes les adresses d'un collaborateur.
     *
     * @return Address[]
     */
    public function findByStaffMember(StaffMember $staffMember): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.staffMember = :staffMember')
            ->andWhere('a.tenant = :tenant')
            ->setParameter('staffMember', $staffMember)
            ->setParameter('tenant', $staffMember->getTenant())
            ->orderBy('a.active', 'DESC')
            ->addOrderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne uniquement les adresses actives d'un collaborateur.
     *
     * @return Address[]
     */
    public function findActiveByStaffMember(StaffMember $staffMember): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.staffMember = :staffMember')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :active')
            ->setParameter('staffMember', $staffMember)
            ->setParameter('tenant', $staffMember->getTenant())
            ->setParameter('active', true)
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les adresses d'un Tenant par ville
     * et éventuellement par code postal.
     *
     * La recherche inclut les adresses actives et inactives.
     *
     * @return Address[]
     */
    public function findByLocation(
        Tenant $tenant,
        string $city,
        ?string $postalCode = null
    ): array {
        $city = trim($city);

        if ($city === '') {
            return [];
        }

        $queryBuilder = $this->createQueryBuilder('a')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('LOWER(a.city) LIKE LOWER(:city)')
            ->setParameter('tenant', $tenant)
            ->setParameter('city', '%' . $city . '%');

        if ($postalCode !== null && trim($postalCode) !== '') {
            $queryBuilder
                ->andWhere('a.postalCode = :postalCode')
                ->setParameter('postalCode', trim($postalCode));
        }

        return $queryBuilder
            ->orderBy('a.city', 'ASC')
            ->addOrderBy('a.postalCode', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

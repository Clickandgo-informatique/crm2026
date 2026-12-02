<?php

namespace App\Repository;

use App\Entity\Address;
use App\Entity\AddressUsage;
use App\Entity\Establishment;
use App\Entity\Organization;
use App\Entity\StaffMember;
use App\Enum\AddressUsageType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository de gestion des usages des adresses.
 *
 * Permet de retrouver les usages d'une adresse et les usages
 * définis par défaut pour chaque type de propriétaire.
 *
 * @extends ServiceEntityRepository<AddressUsage>
 */
class AddressUsageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AddressUsage::class);
    }

    /**
     * Récupère tous les usages associés à une adresse,
     * y compris les usages inactifs.
     *
     * @return AddressUsage[]
     */
    public function findByAddress(Address $address): array
    {
        return $this->createQueryBuilder('au')
            ->andWhere('au.address = :address')
            ->setParameter('address', $address)
            ->orderBy('au.isDefault', 'DESC')
            ->addOrderBy('au.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les usages actifs d'une adresse active.
     *
     * @return AddressUsage[]
     */
    public function findActiveByAddress(Address $address): array
    {
        return $this->createQueryBuilder('au')
            ->innerJoin('au.address', 'a')
            ->andWhere('au.address = :address')
            ->andWhere('au.active = :usageActive')
            ->andWhere('a.active = :addressActive')
            ->setParameter('address', $address)
            ->setParameter('usageActive', true)
            ->setParameter('addressActive', true)
            ->orderBy('au.isDefault', 'DESC')
            ->addOrderBy('au.type', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche un usage précis pour une adresse,
     * qu'il soit actif ou inactif.
     */
    public function findByAddressAndType(
        Address $address,
        AddressUsageType $type
    ): ?AddressUsage {
        return $this->createQueryBuilder('au')
            ->andWhere('au.address = :address')
            ->andWhere('au.type = :type')
            ->setParameter('address', $address)
            ->setParameter('type', $type)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche l'usage par défaut d'une organisation
     * pour un type donné.
     */
    public function findDefaultByOrganization(
        Organization $organization,
        AddressUsageType $type
    ): ?AddressUsage {
        return $this->createQueryBuilder('au')
            ->innerJoin('au.address', 'a')
            ->andWhere('a.organization = :organization')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :addressActive')
            ->andWhere('au.type = :type')
            ->andWhere('au.active = :usageActive')
            ->andWhere('au.isDefault = :isDefault')
            ->setParameter('organization', $organization)
            ->setParameter('tenant', $organization->getTenant())
            ->setParameter('addressActive', true)
            ->setParameter('type', $type)
            ->setParameter('usageActive', true)
            ->setParameter('isDefault', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche l'usage par défaut d'un établissement
     * pour un type donné.
     */
    public function findDefaultByEstablishment(
        Establishment $establishment,
        AddressUsageType $type
    ): ?AddressUsage {
        return $this->createQueryBuilder('au')
            ->innerJoin('au.address', 'a')
            ->andWhere('a.establishment = :establishment')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :addressActive')
            ->andWhere('au.type = :type')
            ->andWhere('au.active = :usageActive')
            ->andWhere('au.isDefault = :isDefault')
            ->setParameter('establishment', $establishment)
            ->setParameter(
                'tenant',
                $establishment->getOrganization()->getTenant()
            )
            ->setParameter('addressActive', true)
            ->setParameter('type', $type)
            ->setParameter('usageActive', true)
            ->setParameter('isDefault', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche l'usage par défaut d'un collaborateur
     * pour un type donné.
     */
    public function findDefaultByStaffMember(
        StaffMember $staffMember,
        AddressUsageType $type
    ): ?AddressUsage {
        return $this->createQueryBuilder('au')
            ->innerJoin('au.address', 'a')
            ->andWhere('a.staffMember = :staffMember')
            ->andWhere('a.tenant = :tenant')
            ->andWhere('a.active = :addressActive')
            ->andWhere('au.type = :type')
            ->andWhere('au.active = :usageActive')
            ->andWhere('au.isDefault = :isDefault')
            ->setParameter('staffMember', $staffMember)
            ->setParameter('tenant', $staffMember->getTenant())
            ->setParameter('addressActive', true)
            ->setParameter('type', $type)
            ->setParameter('usageActive', true)
            ->setParameter('isDefault', true)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

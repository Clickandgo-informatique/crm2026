<?php

namespace App\Repository;

use App\Entity\Checklist;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository de l'entité Checklist.
 *
 * Les recherches sont systématiquement limitées au Tenant propriétaire
 * afin de respecter l'isolation des données du CRM.
 *
 * @extends ServiceEntityRepository<Checklist>
 */
class ChecklistRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Checklist::class);
    }

    /**
     * Recherche toutes les checklists d'un Tenant.
     *
     * @return Checklist[]
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('checklist.position', 'ASC')
            ->addOrderBy('checklist.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les checklists actives d'un Tenant.
     *
     * @return Checklist[]
     */
    public function findActiveByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->andWhere('checklist.isActive = :isActive')
            ->setParameter('tenant', $tenant)
            ->setParameter('isActive', true)
            ->orderBy('checklist.position', 'ASC')
            ->addOrderBy('checklist.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les checklists associées à un objet métier.
     *
     * Le Tenant est obligatoire pour empêcher l'accès aux données
     * d'un autre espace.
     *
     * @return Checklist[]
     */
    public function findByContext(
        Tenant $tenant,
        string $contextType,
        int $contextId
    ): array {
        return $this->createQueryBuilder('checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->andWhere('checklist.contextType = :contextType')
            ->andWhere('checklist.contextId = :contextId')
            ->setParameter('tenant', $tenant)
            ->setParameter('contextType', $contextType)
            ->setParameter('contextId', $contextId)
            ->orderBy('checklist.position', 'ASC')
            ->addOrderBy('checklist.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche une checklist par son identifiant interne et son Tenant.
     *
     * @return Checklist|null
     */
    public function findOneByIdAndTenant(
        int $id,
        Tenant $tenant
    ): ?Checklist {
        return $this->createQueryBuilder('checklist')
            ->andWhere('checklist.id = :id')
            ->andWhere('checklist.tenant = :tenant')
            ->setParameter('id', $id)
            ->setParameter('tenant', $tenant)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
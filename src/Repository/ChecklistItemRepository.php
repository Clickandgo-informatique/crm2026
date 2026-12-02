<?php

namespace App\Repository;

use App\Entity\Checklist;
use App\Entity\ChecklistItem;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository de l'entité ChecklistItem.
 *
 * Les éléments sont recherchés à travers leur checklist afin de
 * garantir le cloisonnement des données par Tenant.
 *
 * @extends ServiceEntityRepository<ChecklistItem>
 */
class ChecklistItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ChecklistItem::class);
    }

    /**
     * Recherche les éléments d'une checklist appartenant au Tenant.
     *
     * @return ChecklistItem[]
     */
    public function findByChecklistAndTenant(
        Checklist $checklist,
        Tenant $tenant
    ): array {
        return $this->createQueryBuilder('item')
            ->innerJoin('item.checklist', 'checklist')
            ->andWhere('item.checklist = :checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->setParameter('checklist', $checklist)
            ->setParameter('tenant', $tenant)
            ->orderBy('item.position', 'ASC')
            ->addOrderBy('item.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche tous les éléments des checklists d'un Tenant.
     *
     * @return ChecklistItem[]
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('item')
            ->innerJoin('item.checklist', 'checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('checklist.position', 'ASC')
            ->addOrderBy('item.position', 'ASC')
            ->addOrderBy('item.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les éléments non terminés d'une checklist.
     *
     * @return ChecklistItem[]
     */
    public function findIncompleteByChecklistAndTenant(
        Checklist $checklist,
        Tenant $tenant
    ): array {
        return $this->createQueryBuilder('item')
            ->innerJoin('item.checklist', 'checklist')
            ->andWhere('item.checklist = :checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->andWhere('item.isCompleted = :isCompleted')
            ->setParameter('checklist', $checklist)
            ->setParameter('tenant', $tenant)
            ->setParameter('isCompleted', false)
            ->orderBy('item.position', 'ASC')
            ->addOrderBy('item.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les éléments terminés d'une checklist.
     *
     * @return ChecklistItem[]
     */
    public function findCompletedByChecklistAndTenant(
        Checklist $checklist,
        Tenant $tenant
    ): array {
        return $this->createQueryBuilder('item')
            ->innerJoin('item.checklist', 'checklist')
            ->andWhere('item.checklist = :checklist')
            ->andWhere('checklist.tenant = :tenant')
            ->andWhere('item.isCompleted = :isCompleted')
            ->setParameter('checklist', $checklist)
            ->setParameter('tenant', $tenant)
            ->setParameter('isCompleted', true)
            ->orderBy('item.position', 'ASC')
            ->addOrderBy('item.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche un élément par son identifiant et son Tenant.
     *
     * @return ChecklistItem|null
     */
    public function findOneByIdAndTenant(
        int $id,
        Tenant $tenant
    ): ?ChecklistItem {
        return $this->createQueryBuilder('item')
            ->innerJoin('item.checklist', 'checklist')
            ->andWhere('item.id = :id')
            ->andWhere('checklist.tenant = :tenant')
            ->setParameter('id', $id)
            ->setParameter('tenant', $tenant)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
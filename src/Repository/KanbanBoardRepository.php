<?php

namespace App\Repository;

use App\Entity\KanbanBoard;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<KanbanBoard>
 */
class KanbanBoardRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, KanbanBoard::class);
    }

    /**
     * Récupère les tableaux d'un tenant dans leur ordre d'affichage.
     *
     * @return KanbanBoard[]
     */
    public function findByTenant(Tenant $tenant): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('b.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la position maximale des tableaux d'un tenant.
     * Retourne -1 si aucun tableau n'existe.
     */
    public function findMaxPosition(Tenant $tenant): int
    {
        $result = $this->createQueryBuilder('b')
            ->select('MAX(b.position)')
            ->andWhere('b.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (int) $result : -1;
    }
}

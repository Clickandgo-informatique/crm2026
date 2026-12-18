<?php

namespace App\Repository;

use App\Entity\KanbanCard;
use App\Entity\KanbanColumn;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<KanbanCard>
 */
class KanbanCardRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, KanbanCard::class);
    }

    /**
     * Récupère les cartes d'une colonne dans leur ordre d'affichage.
     *
     * @return KanbanCard[]
     */
    public function findByColumn(KanbanColumn $column): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.column = :column')
            ->setParameter('column', $column)
            ->orderBy('c.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la position maximale des cartes d'une colonne.
     * Retourne -1 si aucune carte n'existe.
     */
    public function findMaxPosition(KanbanColumn $column): int
    {
        $result = $this->createQueryBuilder('c')
            ->select('MAX(c.position)')
            ->andWhere('c.column = :column')
            ->setParameter('column', $column)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (int) $result : -1;
    }
}

<?php

namespace App\Repository;

use App\Entity\KanbanBoard;
use App\Entity\KanbanColumn;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<KanbanColumn>
 */
class KanbanColumnRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, KanbanColumn::class);
    }

    /**
     * Récupère les colonnes d'un tableau dans leur ordre d'affichage.
     *
     * @return KanbanColumn[]
     */
    public function findByBoard(KanbanBoard $board): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.board = :board')
            ->setParameter('board', $board)
            ->orderBy('c.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la position maximale des colonnes d'un tableau.
     * Retourne -1 si aucune colonne n'existe.
     */
    public function findMaxPosition(KanbanBoard $board): int
    {
        $result = $this->createQueryBuilder('c')
            ->select('MAX(c.position)')
            ->andWhere('c.board = :board')
            ->setParameter('board', $board)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (int) $result : -1;
    }
}

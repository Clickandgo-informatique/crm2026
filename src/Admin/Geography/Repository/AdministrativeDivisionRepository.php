<?php

declare(strict_types=1);

namespace App\Admin\Geography\Repository;

use App\Admin\Geography\Entity\AdministrativeDivision;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AdministrativeDivision>
 */
class AdministrativeDivisionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AdministrativeDivision::class);
    }
}

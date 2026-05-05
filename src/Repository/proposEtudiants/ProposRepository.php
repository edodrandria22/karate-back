<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\Propos;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;


class ProposRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Propos::class);
    }
}

<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\Etudiants;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;


class EtudiantsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiants::class);
    }
}

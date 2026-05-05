<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\CeinturesEtudiants;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class CeinturesEtudiantsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CeinturesEtudiants::class);
    }
}

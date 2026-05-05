<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\Ceintures;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class CeinturesRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ceintures::class);
    }
}

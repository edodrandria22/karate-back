<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\PhotoEtudiants;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;


class PhotoEtudiantsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PhotoEtudiants::class);
    }
}

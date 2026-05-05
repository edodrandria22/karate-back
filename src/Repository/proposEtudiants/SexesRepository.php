<?php

namespace App\Repository\proposEtudiants;

use App\Entity\proposEtudiants\Sexes;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;


class SexesRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sexes::class);
    }
}

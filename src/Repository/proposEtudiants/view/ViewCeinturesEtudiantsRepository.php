<?php

namespace App\Repository\proposEtudiants\view;

use App\Entity\proposEtudiants\view\ViewCeinturesEtudiants;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class ViewCeinturesEtudiantsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ViewCeinturesEtudiants::class);
    }
}

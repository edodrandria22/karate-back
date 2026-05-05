<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseGrade;
use App\Repository\proposEtudiants\CeinturesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CeinturesRepository::class)]
class Ceintures extends BaseGrade
{
    
}

<?php

namespace App\Entity\proposEtudiants;

use App\Entity\utils\BaseNom;
use App\Repository\proposEtudiants\SexesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SexesRepository::class)]
class Sexes extends BaseNom
{
    
}

<?php

namespace App\Entity\payments;

use App\Entity\utils\BaseNom;
use App\Repository\payments\TypePaymentsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypePaymentsRepository::class)]
class TypePayments extends BaseNom
{
    
}

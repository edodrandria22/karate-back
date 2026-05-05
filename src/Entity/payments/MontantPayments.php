<?php

namespace App\Entity\payments;

use App\Entity\payments\BaseMontants;
use App\Repository\payments\MontantPaymentsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MontantPaymentsRepository::class)]
class MontantPayments extends BaseMontants
{
    
}

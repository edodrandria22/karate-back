<?php

namespace App\Repository\payments;

use App\Entity\payments\MontantPayments;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class MontantPaymentsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MontantPayments::class);
    }
}

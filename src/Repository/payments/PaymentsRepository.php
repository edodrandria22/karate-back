<?php

namespace App\Repository\payments;

use App\Entity\payments\Payments;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class PaymentsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Payments::class);
    }
}

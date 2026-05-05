<?php

namespace App\Repository\payments;

use App\Entity\payments\TypePayments;
use App\Repository\utils\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;
class TypePaymentsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TypePayments::class);
    }
}

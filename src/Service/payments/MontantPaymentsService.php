<?php

namespace App\Service\payments;

use App\Repository\payments\MontantPaymentsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class MontantPaymentsService extends BaseService
{
    private MontantPaymentsRepository $repository;
    public function __construct(EntityManagerInterface $em, MontantPaymentsRepository $repository)
    {
        $this->em = $em;
        $this->repository = $repository;
    
         parent::__construct($em);
    }
    protected function getRepository()
    {
        return $this->repository;
    }    
}


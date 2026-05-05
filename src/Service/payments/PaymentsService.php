<?php

namespace App\Service\payments;

use App\Repository\payments\PaymentsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class PaymentsService extends BaseService
{
    private PaymentsRepository $repository;
    public function __construct(EntityManagerInterface $em, PaymentsRepository $repository)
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
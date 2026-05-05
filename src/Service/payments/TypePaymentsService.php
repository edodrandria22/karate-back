<?php

namespace App\Service\payments;

use App\Repository\payments\TypePaymentsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class TypePaymentsService extends BaseService
{
    private TypePaymentsRepository $repository;
    public function __construct(EntityManagerInterface $em, TypePaymentsRepository $repository)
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


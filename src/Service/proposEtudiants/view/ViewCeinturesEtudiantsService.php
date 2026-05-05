<?php

namespace App\Service\proposEtudiants\view;

use App\Dto\utils\ConditionCriteria;
use App\Dto\utils\OrderCriteria;
use App\Repository\proposEtudiants\view\ViewCeinturesEtudiantsRepository;
use App\Service\utils\BaseService;
use Doctrine\ORM\EntityManagerInterface;

class ViewCeinturesEtudiantsService extends BaseService
{
    private ViewCeinturesEtudiantsRepository $repository;
    public function __construct(EntityManagerInterface $em, ViewCeinturesEtudiantsRepository $repository)
    {
        $this->em = $em;
        $this->repository = $repository;
    
         parent::__construct($em);
    }
    protected function getRepository()
    {
        return $this->repository;
    }
    public function getByEtudiantId(int $etudiantId): array
    {
         $conditions = [
            new ConditionCriteria('etudiantId', $etudiantId, '='),
        ];
        $orderCriteria = new OrderCriteria('dateObtention', 'DESC');

        
        $result = $this->search($conditions, $orderCriteria);
        return $result;

    }
}

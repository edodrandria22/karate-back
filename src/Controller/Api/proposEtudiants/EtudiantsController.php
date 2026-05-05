<?php

namespace App\Controller\Api\proposEtudiants;


use App\Controller\Api\utils\BaseApiController;
use App\Dto\proposEtudiants\EtudiantsDto;
use App\Dto\utils\OrderCriteria;
use App\Service\proposEtudiants\EtudiantsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Annotation\TokenRequired;

#[Route('/etudiants')]
class EtudiantsController extends BaseApiController
{
    private EtudiantsService $etudiantsService;

    public function __construct(EtudiantsService $etudiantsService)
    {
        $this->etudiantsService = $etudiantsService;
    }

    #[Route('', name: 'getEtudiants', methods: ['GET'])]
    #[TokenRequired(['Admin'])]
    public function getEtudiants(): JsonResponse
    {
        try {
            $orderCriteria = new OrderCriteria();
            $orderCriteria->setField('createdAt');
            $orderCriteria->setDirection('ASC');

            $users = $this->etudiantsService->getAll($orderCriteria);
            $excludes = ['createdAt','deletedAt'];
            $data = $this->etudiantsService->transformerArray($users,$excludes);
            return $this->jsonSuccess($data);

        } catch (\Exception $e) {
                return $this->jsonError($e->getMessage());

        }

    }
    #[Route('', name: 'insertEtudiants', methods: ['POST'])]
    #[TokenRequired(['Admin'])]
    public function insertEtudiants(Request $request): JsonResponse
    {
         try {
            $dto = $this->deserializeAndValidate(
                $request,
                EtudiantsDto::class
            );
            $etudiant = $this->etudiantsService->saveDto($dto);
            
            $excludes = ['createdAt', 'deletedAt'];
            $data = $etudiant->toArray($excludes);
            return $this->jsonSuccess($data);

        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), $e->getCode() ?: 400);
        }

    }
    
    #[Route('/{id}', name: 'getDetail', methods: ['GET'])]
    #[TokenRequired(['Admin'])]
    public function getDetail(int $id): JsonResponse
    {
        try {
            $data = $this->etudiantsService->getDetailJson($id);
            return $this->jsonSuccess($data);
        } catch (\Exception $e) {
            return $this->jsonError($e->getMessage());
        }
    }


    
}

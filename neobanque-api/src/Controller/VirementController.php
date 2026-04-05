<?php

namespace App\Controller;

use App\Dto\VirementInput;
use App\Service\VirementService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api')]
class VirementController extends AbstractController
{
    public function __construct(
        private readonly VirementService $virementService,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('/virements', name: 'api_virements_post', methods: ['POST'])]
    public function effectuerVirement(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json(['error' => 'Corps JSON invalide'], Response::HTTP_BAD_REQUEST);
        }

        $input = new VirementInput();
        $input->idCompteSource      = (int) ($data['idCompteSource'] ?? 0);
        $input->idCompteDestination = (int) ($data['idCompteDestination'] ?? 0);
        $input->montant             = (float) ($data['montant'] ?? 0);
        $input->motif               = $data['motif'] ?? null;

        $violations = $this->validator->validate($input);
        if (count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[$violation->getPropertyPath()] = $violation->getMessage();
            }
            return $this->json(['errors' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $result = $this->virementService->effectuer($input);

        $status = $result['success'] ? Response::HTTP_CREATED : Response::HTTP_UNPROCESSABLE_ENTITY;

        return $this->json($result, $status);
    }
}

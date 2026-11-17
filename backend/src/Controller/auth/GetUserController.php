<?php

declare(strict_types=1);

namespace App\Controller\auth;

use App\Application\Response\Factory\ObjectResponseFactory;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Security\Permissions;

#[Route(path: '/api/user/{userId}', methods: ['GET'])]
class GetUserController extends AbstractController
{
    public function __construct(
        private readonly ObjectResponseFactory $objectResponseFactory,
    ) {}

    public function __invoke(
        #[MapEntity(mapping: ['userId' => 'uuid'])]
        User $user,
    ): JsonResponse {
        //  $this->denyAccessUnlessGranted(Permissions::READ, $user);

        return $this->objectResponseFactory->create($user);
    }
}

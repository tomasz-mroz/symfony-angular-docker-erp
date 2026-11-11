<?php

namespace App\Controller\Permissions;

use App\Application\CQRS\Query\GetPermissionsConfigQuery;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/permissions')]
class GetPermissionsController extends AbstractController
{
    public function __construct(
        private readonly GetPermissionsConfigQuery $getPermissionsConfigQuery
    ) {}

    #[Route('', name: 'api_permissions_get', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        return $this->json([
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),
            'permissions' => $user->getPermissions(),
            'config' => $this->getPermissionsConfigQuery->handle(),
        ]);
    }
}
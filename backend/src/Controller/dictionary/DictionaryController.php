<?php

declare(strict_types=1);

namespace App\Application\Controller\Dictionary;

use App\Application\Cqrs\Query\Dictionary\DictionaryQuery;
use App\Application\Cqrs\QueryParams\Dictionary\DictionaryParams;
use App\Application\Response\Factory\ObjectListResponseFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/dictionary', name: 'dictionary_list', methods: ['GET'])]
final class DictionaryController extends AbstractController
{
    public function __construct(
        private DictionaryQuery $dictionaryQuery,
        private ObjectListResponseFactory $responseFactory,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $type = $request->query->getString('type');
        $params = new DictionaryParams(type: $type !== '' ? $type : null);

        $items = $this->dictionaryQuery->query($params);

        return $this->responseFactory->create($items);
    }
}
<?php

namespace App\Controller;

use App\Entity\Tariff;
use App\Repository\TariffRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
class ApiController extends AbstractController
{
    #[Route('/tariffs', name: 'tariffs_index', methods: ['GET'])]
    public function index(Request $request, TariffRepository $tariffRepository): JsonResponse
    {
        $query = $request->query->get('q');

        $categoryRaw = $request->query->get('category');
        $categoryId = (is_numeric($categoryRaw) && (int) $categoryRaw > 0) ? (int) $categoryRaw : null;

        $maxPriceRaw = $request->query->get('max_price');
        $maxPrice = (is_numeric($maxPriceRaw) && (int) $maxPriceRaw > 0) ? (int) $maxPriceRaw : null;

        $tariffs = $tariffRepository->findFiltered($query, $categoryId, $maxPrice);
        $data = array_map(fn (Tariff $t) => $this->serializeTariff($t), $tariffs);

        return $this->json([
            'count' => count($data),
            'items' => $data,
        ]);
    }

    #[Route('/tariffs/{id}', name: 'tariffs_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, TariffRepository $tariffRepository): JsonResponse
    {
        $tariff = $tariffRepository->find($id);

        if (!$tariff) {
            return $this->json(['error' => 'Тариф не знайдено'], 404);
        }

        return $this->json($this->serializeTariff($tariff));
    }

    private function serializeTariff(Tariff $tariff): array
    {
        $category = $tariff->getCategory();

        return [
            'id' => $tariff->getId(),
            'name' => $tariff->getName(),
            'speedMbps' => $tariff->getSpeedMbps(),
            'price' => $tariff->getPrice(),
            'hasTv' => $tariff->isHasTv(),
            'description' => $tariff->getDescription(),
            'category' => $category ? [
                'id' => $category->getId(),
                'name' => $category->getName(),
            ] : null,
        ];
    }
}
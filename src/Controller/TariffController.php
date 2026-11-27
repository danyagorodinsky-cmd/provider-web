<?php

namespace App\Controller;

use App\Entity\Tariff;
use App\Repository\CategoryRepository;
use App\Repository\TariffRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TariffController extends AbstractController
{
    #[Route('/', name: 'app_tariff_index', methods: ['GET'])]
    public function index(
        Request $request,
        TariffRepository $tariffRepository,
        CategoryRepository $categoryRepository
    ): Response {
        $query = $request->query->get('q');

        $categoryRaw = $request->query->get('category');
        $categoryId = (is_numeric($categoryRaw) && (int) $categoryRaw > 0) ? (int) $categoryRaw : null;

        $maxPriceRaw = $request->query->get('max_price');
        $maxPrice = (is_numeric($maxPriceRaw) && (int) $maxPriceRaw > 0) ? (int) $maxPriceRaw : null;

        $tariffs = $tariffRepository->findFiltered($query, $categoryId, $maxPrice);
        $categories = $categoryRepository->findBy([], ['name' => 'ASC']);

        return $this->render('tariff/index.html.twig', [
            'tariffs' => $tariffs,
            'categories' => $categories,
            'currentQuery' => $query,
            'currentCategory' => $categoryId,
            'currentMaxPrice' => $maxPrice,
        ]);
    }

    #[Route('/tariff/{id}', name: 'app_tariff_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Tariff $tariff): Response
    {
        return $this->render('tariff/show.html.twig', [
            'tariff' => $tariff,
        ]);
    }
}
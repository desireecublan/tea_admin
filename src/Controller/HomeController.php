<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Twig\Environment;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HomeController extends AbstractController
{
    private $loader;

    public function __construct(Environment $twig)
    {
        $this->loader = $twig->getLoader();
    }

    #[Route('/', name: 'home')]
    public function index(
        \App\Repository\CategoryRepository $categoryRepository,
        \App\Repository\ProductsRepository $productsRepository,
        \App\Repository\ProductVariantsRepository $productVariantsRepository,
        \App\Repository\SupplierRepository $supplierRepository,
        \App\Repository\StocksRepository $stocksRepository,
    ): Response {
        $categories = $categoryRepository->findAll();
        $lowStocks = $stocksRepository->findLowStockProducts(10); // Products with stock <= 10
        $expiredStocks = $stocksRepository->findExpiredStocks();
        $damagedStocks = $stocksRepository->findDamagedStocks();
        $categoryDistribution = $productsRepository->getCategoryDistribution();

        return $this->render('index.html.twig', [
            'categories' => $categories,
            'lowStocks' => $lowStocks,
            'expiredStocks' => $expiredStocks,
            'damagedStocks' => $damagedStocks,
            'categoryDistribution' => $categoryDistribution,
            'categoriesCount' => $categoryRepository->count([]),
            'productsCount' => $productsRepository->count([]),
            'variantsCount' => $productVariantsRepository->count([]),
            'suppliersCount' => $supplierRepository->count([]),
            'stocksCount' => $stocksRepository->count([]),
        ]);
    }

    #[Route('/index', name: 'app_home')]
    public function home(
        \App\Repository\CategoryRepository $categoryRepository,
        \App\Repository\ProductsRepository $productsRepository,
        \App\Repository\ProductVariantsRepository $productVariantsRepository,
        \App\Repository\SupplierRepository $supplierRepository,
        \App\Repository\StocksRepository $stocksRepository,
    ): Response {
        $categories = $categoryRepository->findAll();
        $lowStocks = $stocksRepository->findLowStockProducts(10); // Products with stock <= 10
        $expiredStocks = $stocksRepository->findExpiredStocks();
        $damagedStocks = $stocksRepository->findDamagedStocks();
        $categoryDistribution = $productsRepository->getCategoryDistribution();

        return $this->render('index.html.twig', [
            'categories' => $categories,
            'lowStocks' => $lowStocks,
            'expiredStocks' => $expiredStocks,
            'damagedStocks' => $damagedStocks,
            'categoryDistribution' => $categoryDistribution,
            'categoriesCount' => $categoryRepository->count([]),
            'productsCount' => $productsRepository->count([]),
            'variantsCount' => $productVariantsRepository->count([]),
            'suppliersCount' => $supplierRepository->count([]),
            'stocksCount' => $stocksRepository->count([]),
        ]);
    }

    #[Route('/inventory/filter', name: 'app_inventory_filter', methods: ['GET'])]
    public function filterInventory(
        \Symfony\Component\HttpFoundation\Request $request,
        \App\Repository\ProductsRepository $productsRepository
    ): \Symfony\Component\HttpFoundation\JsonResponse {
        $categoryId = $request->query->get('category_id');
        $categoryId = $categoryId ? (int)$categoryId : null;
        $full = $request->query->get('full') === 'true';

        $inventoryData = $productsRepository->getInventorySummaryByCategory($categoryId, $full);

        $html = $this->renderView('partials/inventory_summary.html.twig', [
            'inventoryData' => $inventoryData,
        ]);

        return new \Symfony\Component\HttpFoundation\JsonResponse([
            'html' => $html,
        ]);
    }

    #[Route(
        '/{path}',
        name: 'app_home_root',
        requirements: [
            // This excludes routes already handled by other controllers
            'path' => '^(?!products|category|supplier|stocks|product/variants|inventory|_profiler|_wdt).+'
        ]
    )]
    public function root(string $path): Response
    {
        $template = $path . '.html.twig';

        if ($this->loader->exists($template)) {
            return $this->render($template);
        }

        throw $this->createNotFoundException('Page not found!');
    }
}

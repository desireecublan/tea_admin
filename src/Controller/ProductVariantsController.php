<?php

namespace App\Controller;

use App\Entity\ProductVariants;
use App\Form\ProductVariantsType;
use App\Repository\ProductVariantsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product/variants')]
final class ProductVariantsController extends AbstractController{
    #[Route(name: 'app_product_variants_index', methods: ['GET'])]
    public function index(ProductVariantsRepository $productVariantsRepository): Response
    {
        return $this->render('product_variants/index.html.twig', [
            'product_variants' => $productVariantsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_product_variants_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $productVariant = new ProductVariants();
        $form = $this->createForm(ProductVariantsType::class, $productVariant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($productVariant);
            $entityManager->flush();

            return $this->redirectToRoute('app_product_variants_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('product_variants/new.html.twig', [
            'product_variant' => $productVariant,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_product_variants_show', methods: ['GET'])]
    public function show(ProductVariants $productVariant): Response
    {
        return $this->render('product_variants/show.html.twig', [
            'product_variant' => $productVariant,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_product_variants_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ProductVariants $productVariant, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProductVariantsType::class, $productVariant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_product_variants_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('product_variants/edit.html.twig', [
            'product_variant' => $productVariant,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_product_variants_delete', methods: ['POST'])]
    public function delete(Request $request, ProductVariants $productVariant, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$productVariant->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($productVariant);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_product_variants_index', [], Response::HTTP_SEE_OTHER);
    }
}

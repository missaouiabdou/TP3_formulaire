<?php
// src/Controller/ProductController.php

namespace App\Controller;

use App\Form\Data\ProductOrderData;
use App\Form\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request): Response
    {
        // 1. Création de l'objet données
        $productOrderData = new ProductOrderData();

        // 2. Création du formulaire
        $form = $this->createForm(ProductType::class, $productOrderData, [
            'action' => $this->generateUrl('app_cart'), // L'action pointe vers /cart
            'method' => 'POST',
        ]);

        // 3. Traitement de la soumission (optionnel pour l'affichage, mais nécessaire pour le fonctionnement)
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Ici, vous redirigeriez vers le panier ou traiteriez les données
            return $this->redirectToRoute('app_cart');
        }

        return $this->render('product/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/cart', name: 'app_cart')]
    public function cart(): Response
    {
        return new Response('Produit ajouté au panier ! (Simulation)');
    }
}

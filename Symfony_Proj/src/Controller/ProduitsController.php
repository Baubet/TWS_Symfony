<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitsController extends AbstractController
{
    #[Route('/produits', name: 'produit_list')]
    public function index(): Response
    {
        return $this->render('produits/produits.html.twig', [
            'controller_name' => 'ProduitsController',
        ]);
    }
}

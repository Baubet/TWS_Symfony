<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MenuController extends AbstractController
{
    #[Route('/menu', name: 'app_menu')]
    public function menu(Security $security): Response
    {
        $contenus = [];
        $quantiteTotale = 0;

        $user = $security->getUser();
        $roles = $user?->getRoles() ?? [];

        if ($user && !in_array('ROLE_SUPER_ADMIN', $roles)) {
            $paniers = $user->getPaniers();

            if (!$paniers->isEmpty()) {
                $panier = $paniers->first(); // si plusieurs, ici on prend le premier

                foreach ($panier->getContenus() as $ligne) {
                    $produit = $ligne->getProduit();
                    $nom = $produit?->getLibelle() ?? 'Produit inconnu';
                    $qte = $ligne->getQuantite() ?? 0;

                    $contenus[] = [
                        'nom' => $nom,
                        'quantite' => $qte,
                    ];

                    $quantiteTotale += $qte;
                }
            }
        }

        return $this->render('menu/menu.html.twig', [
            'contenus' => $contenus,
            'quantiteTotale' => $quantiteTotale,
        ]);
    }

}

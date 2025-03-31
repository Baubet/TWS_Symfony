<?php

namespace App\Controller\Partial;

use App\Service\MenuService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MenuController extends AbstractController
{
    #[Route('/menu', name: 'app_fragment_menu')]
    public function menu(MenuService $MenuService): Response
    {
        $quantiteTotale = 0;

        $user = $this->getUser();
        if ($user) {
            $quantiteTotale = $MenuService->getQuantiteTotale($user->getId());
        }

        return $this->render('menu/_menu.html.twig', [
            'quantiteTotale' => $quantiteTotale,
        ]);
    }

}

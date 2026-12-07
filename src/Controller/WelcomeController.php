<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class WelcomeController extends AbstractController
{

    #[Route('/', name: 'app_welcome')]
    public function test(Security $security): Response {

        $pays = "";

        $user = $security->getUser();

        if ($user) {
            $pays = $user->getPays()?->getNom() ?? ''; // on récupère le nom du pays
        }

        return $this->render('welcome/accueil.html.twig', [
            'pays' => $pays,
        ]);
    }

}


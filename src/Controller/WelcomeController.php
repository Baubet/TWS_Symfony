<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;


class WelcomeController extends AbstractController
{

    #[Route('/', name: 'app_welcome')]
    public function test(): Response {
        //return new Response('Bienvenue test !');
        return $this->render('welcome/accueil.html.twig');
    }

}


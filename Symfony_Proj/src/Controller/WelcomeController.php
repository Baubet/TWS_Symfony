<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;


class WelcomeController extends AbstractController
{
    /*#[Route('/', name: 'app_welcome')]
    public function index(Security $security): Response
    {
        // On récupère l'utilisateur connecté
        $user = $security->getUser();
        $role = 'non connecté'; // par défault

        // On récupère son rôle
        if ($user) { // != null (un utilisateur doit bien être connecté)
            $roles = $user->getRoles();
            if (in_array('ROLE_SUPER_ADMIN', $roles)) {
                $role = 'Super-Administrateur';
            } elseif (in_array('ROLE_ADMIN', $roles)) {
                $role = 'Administrateur';
            } else {
                $role = 'Client';
            }
        }

        return $this->render('welcome/menu.html.twig', [
            'role' => $role,
            'user' => $user,
        ]);
    }*/

    #[Route('/', name: 'app_welcome')]
    public function test(): Response {
        //return new Response('Bienvenue test !');
        return $this->render('welcome/index.html.twig');
    }

}


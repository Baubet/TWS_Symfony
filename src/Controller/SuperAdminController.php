<?php

namespace App\Controller;

use App\Entity\Users;
use App\Form\ProduitsType;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SuperAdminController extends AbstractController
{
    #[Route('/super/manage', name: 'app_super_admin')]
    #[IsGranted('ROLE_SUPER_ADMIN')]
    public function addAdmin(Request $request,
                          EntityManagerInterface $em,
                          UserPasswordHasherInterface $hasher
    ): Response
    {
        $user = new Users();
        $form = $this->createForm(RegistrationType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            $user->setPassword($hasher->hashPassword($user, $user->getPassword()));
            $user->setRoles(['ROLE_ADMIN']);

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Compte administrateur créé avec succès !');
            return $this->redirectToRoute('app_super_admin');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Le formulaire n\'est pas valide.');
        }

        return $this->render('super_admin/sadmin.html.twig', [
            'form' => $form->createView()
        ]);
    }
}

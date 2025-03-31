<?php

namespace App\Controller;

use App\Entity\Produits;
use App\Form\ProduitsType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminProduitController extends AbstractController
{
    #[Route('/admin/produit', name: 'app_admin_produit')]
    #[IsGranted('ROLE_ADMIN')]
    public function ajoutProduit(Request $request,
                          EntityManagerInterface $em
    ): Response
    {

        $produit = new Produits();
        $form = $this->createForm(ProduitsType::class, $produit);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($produit);
            $em->flush();

            $this->addFlash('success', 'Le produit a été ajouté avec succès !');
            return $this->redirectToRoute('app_admin_produit');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Le produit n\'a pas pu être ajouté.');
        }

        return $this->render('admin/addproduit.html.twig', [
            'form' => $form->createView()
        ]);
    }
}

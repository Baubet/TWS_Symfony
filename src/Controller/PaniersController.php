<?php

namespace App\Controller;

use App\Repository\PaniersRepository;
use App\Repository\ProduitsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PaniersController extends AbstractController
{

    #[Route('/pannier/liste', name: 'app_panier_liste')]
    public function panier(
        ProduitsRepository $produitsRepository,
        PaniersRepository $paniersRepository,
        EntityManagerInterface $em
    ): Response {

        $user = $this->getUser();
        //on récupère le panier de l'utilisateur avec son id
        $paniers = $paniersRepository->findBy(['client' => $user]);

        $produitsName = [];
        $produitsPrice = [];

        foreach ($paniers as $panier) {
            $produit = $produitsRepository->find($panier->getProduit());
            $produitsName[$panier->getId()] = $produit->getLibelle(); // ajout du nom

            $produitsPrice[$panier->getId()] = $produit->getPrix(); // ajout du prix
        }

        return $this->render('paniers/panier.html.twig', [
            'paniers' => $paniers,
            'produitsName' => $produitsName,
            'produitsPrice' => $produitsPrice,
        ]);
    }


    // supprime une ligne de paniers de l'utilisateur et met le stock à jour
    #[Route('/panier/delete/{id}', name: 'produit_panier_delete')]
    public function deleteProduitPanier(int $id,
                                  PaniersRepository $paniersRepository,
                                  ProduitsRepository $produitsRepository,
                                  EntityManagerInterface $em): Response
    {
        $panierSelect = $paniersRepository->find($id);

        if ($panierSelect) {

            $produit = $produitsRepository->find($panierSelect->getProduit());
            $Qte = $panierSelect->getQuantite();
            $produit->setQuantite($produit->getQuantite() + $Qte); // on ajuste le stock
            $em->remove($panierSelect); // suppression du produit du panier
            $em->flush();
            $this->addFlash('success', 'Ce produit a été supprimé du panier.');
        }
        else{ // normalement inutile
            $this->addFlash('error', 'Ce produit n\'existe pas.');
        }

        return $this->redirectToRoute('app_panier_liste'); // retour liste panier de l'utilisateur
    }


    // supprime tout le panier de l'utilisateur
    // et met à jour le stock de tous les produits qui était dans le panier
    #[Route('/panier/deleteAll', name: 'produit_panier_deleteAll')]
    public function deleteAllProduitPanier(PaniersRepository $paniersRepository,
                                           ProduitsRepository $produitsRepository,
                                           EntityManagerInterface $em
    ): Response
    {
        $user = $this->getUser();
        $paniers = $paniersRepository->findBy(['client' => $user]);

        if ($paniers) {

            foreach ($paniers as $panier) {
                $produit = $produitsRepository->find($panier->getProduit());
                $Qte = $panier->getQuantite();
                $produit->setQuantite($produit->getQuantite() + $Qte); // on ajuste le stock
                $em->remove($panier); // suppression du produit du panier
                $em->flush();
                //$this->addFlash('success', 'Ce produit a été supprimé du panier.');
            }
            $this->addFlash('success', 'L\'achat a bien été effectué.');
        }
        else{ // normalement inutile
            $this->addFlash('error', 'Votre panier est déjà vide.');
        }

        return $this->redirectToRoute('app_panier_liste'); // retour vers liste du panier (vide)
    }

    // supprime tout le panier de l'utilisateur (sans mise à jour du stock produit)
    #[Route('/panier/achat', name: 'achat_panier')]
    public function acheterPanier(PaniersRepository $paniersRepository,
                                  EntityManagerInterface $em
    ): Response
    {
        $user = $this->getUser();
        $paniers = $paniersRepository->findBy(['client' => $user]);

        if ($paniers) {

            foreach ($paniers as $panier) {
                $em->remove($panier); // suppression du produit du panier
                $em->flush();
            }
            $this->addFlash('success', 'Votre panier a bien été supprimé.');
        }
        else{ // normalement inutile
            $this->addFlash('error', 'Votre panier est vide. Ajoutez des produits pour les acheter.');
        }

        return $this->redirectToRoute('app_panier_liste'); // retour vers liste du panier (vide)
    }
}

<?php

namespace App\Controller;

use App\Entity\Paniers;
use App\Entity\Produits;
use App\Entity\Users;
use App\Form\ProduitsListType;
use App\Repository\PaniersRepository;
use App\Repository\ProduitsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitsController extends AbstractController
{
    #[Route('/produits/liste', name: 'produits_liste')]
    public function liste(
        Request $request,
        ProduitsRepository $produitsRepository,
        PaniersRepository $paniersRepository,
        EntityManagerInterface $em
    ): Response {

        $user = $this->getUser();
        $produits = $produitsRepository->findAll();

        $quantitesPanier = [];
        $formulaires = [];

        foreach ($produits as $produit) {
            $id = $produit->getId();
            $stock = $produit->getQuantite();

            // retourne l'objet panier sinon null
            $dansPanier = $paniersRepository->findOneBy(['produit' => $produit, 'client' => $user]);

            // on récupère la quantité dans le panier
            $quantiteDansPanier = $dansPanier ? $dansPanier->getQuantite() : 0;
            $quantitesPanier[$id] = $quantiteDansPanier;

            $min = -$quantiteDansPanier;
            $max = $stock;

            // Affichage que si la quantité Panier et stock Produit != 0
            if ($quantiteDansPanier > 0 || $stock > 0) {
                $choices = [];

                // choix de la liste déroulante
                for ($i = $min; $i <= $max; $i++) {
                    $choices[(string) $i] = $i;
                }

                $form = $this->createForm(ProduitsListType::class, null, [
                    'quantite_choices' => $choices,
                ]); // Formulaire Choice (lié à l'id)

                $form->add('submit', SubmitType::class, ['label' => 'Modifier']);
                $form->get('produit_id')->setData($id);
                $form->handleRequest($request);
                if ($form->isSubmitted()) {
                    if ($form->isValid()) {

                        $data = $form->getData();

                        // on récupère la qte du produit (-m à n)
                        $qteSelect = $data['quantite'];

                        // on récupère le produit sélectionné
                        $idProduitSelect = $data['produit_id'];
                        $produitSelect = $produitsRepository->find($idProduitSelect);
                        $produitSelectQTE = $produitSelect ? $produitSelect->getQuantite() : 0;

                        //on récupère le pannier_produit sélectionné
                        $panierSelect = $paniersRepository->findOneBy(['produit' => $produitSelect, 'client' => $user]);
                        $panierSelectQTE = $panierSelect ? $panierSelect->getQuantite() : 0;
                        // Nouvelle quantité dans le panier après modification
                        $nouvelleQuantite = $panierSelectQTE + $qteSelect;

                        // CAS 1 : suppression du produit du panier
                        if ($nouvelleQuantite <= 0) {
                            if ($panierSelectQTE) {
                                $em->remove($panierSelect);
                            }

                            // On rend les produits au stock
                            $produitSelect->setQuantite($produitSelectQTE - $qteSelect);

                        } // CAS 2 : modification vers une quantité > 0
                        else {
                            if (!$panierSelect) { // l'utilisateur n'a pas ce produit dans son panier
                                $newPanier = new Paniers();
                                $newPanier->setProduit($produitSelect);
                                $newPanier->setClient($user);
                                $newPanier->setQuantite($nouvelleQuantite);
                                $em->persist($newPanier);
                            }
                            else{
                                $panierSelect->setQuantite($nouvelleQuantite);
                            }

                            // Mise à jour du stock (retrait ou ajout)
                            $produitSelect->setQuantite($produitSelectQTE - $qteSelect);
                        }

                        $em->flush();

                        return $this->redirectToRoute('produits_liste');
                    } else {
                        // TODO : Exception pour gestion erreur
                        $this->addFlash("error", "La modification n’a pas été prise en compte. Veuillez choisir une quantité valide.");
                    }
                }

                $formulaires[$id] = $form->createView();
            }
        }

        return $this->render('produits/listProduits.html.twig', [
            'produits' => $produits,
            'formulaires' => $formulaires,
            'quantites_panier' => $quantitesPanier,
        ]);
    }

    /*#[Route('/produits/traitement', name: 'produits_liste_traitement', methods: ['POST'])]
    public function traitement(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $form = $this->createForm(ProduitsListType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {

                $data = $form->getData();

                // on récupère la qte du produit (-m à n)
                $qteSelect = $data['quantite'];
                $idProduitSelect = $data['produit_id'];
                $produitSelect = $produitsRepository->find($idProduitSelect);

                // Traitement mise à jour du panier
                $panier = $paniersRepository->findOneBy(['produit' => $produitSelect, 'client' => $user]);
                // Nouvelle quantité dans le panier après modification
                $nouvelleQuantite = $quantiteDansPanier + $qteSelect;

                // CAS 1 : suppression du produit du panier
                if ($nouvelleQuantite <= 0) {
                    if ($panier) {
                        $em->remove($panier);
                    }
                    // On rend les produits au stock
                    $produitSelect->setQuantite($stock + $quantiteDansPanier);
                } // CAS 2 : modification vers une quantité > 0
                else {
                    if (!$panier) {
                        $panier = new Paniers();
                        $panier->setProduit($produitSelect);
                        $panier->setClient($user);
                    }
                    $panier->setQuantite($nouvelleQuantite);
                    $em->persist($panier);

                    // Mise à jour du stock (retrait ou ajout)
                    $produitSelect->setQuantite($stock - $qteSelect);
                }

                $em->flush();

                return $this->redirectToRoute('produits_liste');
            } else {
                // TODO : Exception pour gestion erreur
                $this->addFlash("error", "La modification n’a pas été prise en compte. Veuillez choisir une quantité valide.");
            }
        }
    }*/
}



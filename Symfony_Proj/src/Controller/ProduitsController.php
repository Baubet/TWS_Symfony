<?php

namespace App\Controller;

use App\Entity\Paniers;
use App\Entity\Produits;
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

            // pas d'affichage si la quantité Panier et stock Produit == 0
            if ($quantiteDansPanier > 0 || $stock > 0) {
                $choices = [];

                // choix de la liste déroulante
                for ($i = $min; $i <= $max; $i++) {
                    $choices[$i] = $i;
                }

                $form = $this->createForm(ProduitsListType::class, null, [
                    'quantite_choices' => $choices,
                ]); // Formulaire Choice (lié à l'id)

                $form->add('submit', SubmitType::class, ['label' => 'Modifier']);
                $form->get('produit_id')->setData($id);
                $form->handleRequest($request);

                if ($form->isSubmitted()) {
                    if($form->isValid()){

                        $data = $form->getData();

                        // on récupère la qte du produit (-m à n)
                        $qteSelect = $data['quantite'];

                        // Traitement mise à jour du panier
                        $panier = $paniersRepository->findOneBy(['produit' => $produit, 'client' => $user]);
                        // Nouvelle quantité dans le panier après modification
                        $nouvelleQuantite = $quantiteDansPanier + $qteSelect;

                        // CAS 1 : suppression du produit du panier
                        if ($nouvelleQuantite <= 0) {
                            if ($panier) {
                                $em->remove($panier);
                            }
                            // On rend les produits au stock
                            $produit->setQuantite($stock + $quantiteDansPanier);
                        }
                        // CAS 2 : modification vers une quantité > 0
                        else {
                            if (!$panier) {
                                $panier = new Paniers();
                                $panier->setProduit($produit);
                                $panier->setClient($user);
                            }
                            $panier->setQuantite($nouvelleQuantite);
                            $em->persist($panier);

                            // Mise à jour du stock (retrait ou ajout)
                            $produit->setQuantite($stock - $qteSelect);
                        }

                        $em->flush();

                        return $this->redirectToRoute('produits_liste');
                    }
                    else{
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
}



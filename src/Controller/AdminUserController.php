<?php

namespace App\Controller;

use App\Repository\PaniersRepository;
use App\Repository\ProduitsRepository;
use App\Repository\UsersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminUserController extends AbstractController
{
    #[Route('/admin/user', name: 'app_admin_user')]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(UsersRepository $usersRepository): Response
    {
        //$user = $this->getUser();
        $users = $usersRepository->findAll();
        $usersPaysInfos = [];

        foreach ($users as $user) {
            //on récupère le nom du pays
            $pays = $user->getPays();
            if($pays !== null){
                $usersPaysInfos[$user->getId()] = $pays->getNom();
            }
        }


        return $this->render('admin/admin.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/admin/delete/{id}', name: 'app_admin_delete')]
    public function gestionUsers(
        int $id,
        UsersRepository $usersRepository,
        EntityManagerInterface $em
    ): Response
    {
        //utilisateur qui doit être supprimé
        $user = $usersRepository->find($id);

        if($user !== null){

            // dans le cas où un admin essaye de supprimer son propre compte
            if($user != $this->getUser()){

                // on test si l'utilisateur qui va se faire supprimer est super-admin
                $roles = $user->getRoles();
                foreach ($roles as $role) {
                    if($role === "ROLE_SUPER_ADMIN"){
                        // message flash + redirection
                        $this->addFlash("error", "Vous ne pouvez pas supprimer un super-administrateur.");
                        return $this->redirectToRoute('app_admin_user');
                    }
                }

                // supprimer le panier de l'utilisateur et màj stock
                $paniers = $user->getPaniers();

                foreach ($paniers as $panier) {
                    $produit = $panier->getProduit();
                    $quantite = $panier->getQuantite();
                    if($quantite > 0){
                        // màj du stock
                        $produit->setQuantite($produit->getQuantite() + $quantite);
                        $em->remove($panier); // suppression du produit du panier
                    }else{
                        $em->remove($panier); // suppression du produit du panier
                    }
                }

                // supprimer l'utilisateur
                $em->remove($user);

                $em->flush(); // màj de la bdd

                $this->addFlash('success', 'Utilisateur supprimé avec succès.');
            }
            else{
                $this->addFlash("error", "Vous ne pouvez pas supprimer votre propre compte.");
            }
        }
        else{
            $this->addFlash("error", "L'utilisateur n'existe pas.");
        }

        return $this->redirectToRoute('app_admin_user');
    }

}

<?php

namespace App\Service;

use App\Entity\Users;
use Doctrine\ORM\EntityManagerInterface;

class MenuService
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em) {
        $this->em = $em;
    }

    public function getQuantiteTotale(int $idUser): int
    {

        $user = $this->em->getRepository(Users::class)->find($idUser);

        if (!$user) {
            return 0;
        }else{
            $paniers = $user->getPaniers();

            $nbProduits = 0;
            foreach ($paniers as $panier) {
                $nbProduits += $panier->getQuantite();
            }

            return $nbProduits;
        }

    }
}
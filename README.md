# TWS_Symfony

Boutique en ligne simple réalisée avec Symfony dans le cadre de l'UE Technologies du Web (L3 Informatique, Université de Poitiers).

Auteur : Xavier BAUBET

## Fonctionnalités

- Visiteur : inscription et connexion.
- Client : liste des produits, ajout et retrait du panier avec mise à jour du stock, achat, modification du profil.
- Administrateur : ajout de produits, liste et suppression des utilisateurs.
- Super-administrateur : création de comptes administrateur.

## Technologies

PHP 8.2, Symfony 7.2, Doctrine ORM, Twig, SQLite.

## Prérequis

- PHP 8.2 ou plus avec l'extension pdo_sqlite activée (le projet ne fonctionne pas avec PHP 8.5 ou plus récent)
- Composer
- Symfony CLI (optionnel)

## Installation

```
git clone https://github.com/Baubet/TWS_Symfony.git
cd TWS_Symfony
composer install
```

`composer install` copie automatiquement la base de démonstration `data/demo.db` vers `var/data.db`, la base utilisée par le site.

## Lancement

```
symfony server:start
```

ou, sans Symfony CLI :

```
php -S 127.0.0.1:8000 -t public
```

Le site est ensuite accessible sur http://127.0.0.1:8000.

## Comptes de démonstration

| Rôle                 | Login  | Mot de passe |
|----------------------|--------|--------------|
| Super-administrateur | sadmin | nimdas       |
| Administrateur       | admin  | nimdas       |

Un compte client peut être créé depuis la page d'inscription.

## Réinitialiser la base

Supprimer `var/data.db` puis relancer `composer install`, ou copier directement `data/demo.db` vers `var/data.db`.

## Limites connues

- Projet de TP figé sur Symfony 7.2, qui n'est plus maintenu. Il est donc déprécié et incompatible avec PHP 8.5 et les versions suivantes.
- Les suppressions se font par de simples liens, sans jeton CSRF.

# Buddy Systems
## Auteur(s)
- Blachon Albin
- Cailliez Hugo
- Orellana Louis
- Parpette Mathis

## Rappel du projet
Le Buddy System est une plateforme de mentorat proposée par l’URCA, permettant aux jeunes locaux d’aider et d’accompagner les jeunes internationaux.
Il permet aux étudiants internationaux qui viennent d’arriver en France de rencontrer et échanger avec les étudiants de l’URCA.
Cette plate-forme permet aux différents étudiants de :
- s’inscrire et définir son profil,
- rechercher des étudiants pour un échange linguistique,
- organiser des sorties,
- chatter

## Installation / Configuration du projet

### Installation par `Composer`

Lancer `composer install` pour installer [PHP Coding Standards Fixer](https://cs.symfony.com/) et le configurer dans PhpStorm (le fichier `.php-cs-fixer.php` contient les règles personnalisées basées sur la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html))

### Configurer PhpStorm

Configurer l'intégration de PHP Coding Standards Fixer dans PhpStorm en fixant le jeu de règles sur `Custom` et en désignant `.php-cs-fixer.php` comme fichier de configuration de règles de codage.

## Serveur Web local
Lancez le serveur Web local avec cette commande :
```bash
composer start
```

### Accès au serveur Web
Naviguez alors à partir de cette adresse : <http://10.31.33.101/>

### Utilisateur de test :
Hugo Cailliez (administrateur) :
- mail: root@buddy-systems.fr
- mot de passe : root

Albin Blachon (étudiant international):
- mail: user@buddy-systems.fr
- mot de passe : user

Mathis Parpette (buddy):
- mail : buddy@buddy-systems.fr
- mot de passe : buddy



Le code suit la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html) :

## Commande Composer
### Commande de test
```bash
composer test:phpcs
```
Lance la commande de vérification du code par PHP CS Fixer
<br>
```bash
composer test:twigcs
```
Lance la commande de vérification du code par Twig CS Fixer
$
<br>

```bash
composer test:codeception
```
Lance les tests Codeception en recréant une base de données a chaque fois
<br>

```bash
composer test
```
Lance les scripts Composer « test:phpcs » et « test:twigcs »


### Commande de fix
```bash
composer fix:phpcs
```
Lance la commande de correction du code par PHP CS Fixer
<br>
```bash
composer fix:twigcs
```
Lance la commande de correction du code par Twig CS Fixer
<br>

```bash
composer fix
```
Lance les scripts Composer « fix:phpcs » et « fix:twigcs »

```bash
composer db
```
Détruit la base de données, la reconstruit puis fait des migrations successives et enfin génère des données factices

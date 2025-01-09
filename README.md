# Scoleton - Site Web de Gestion Académique

## Installation

Suivez les étapes ci-dessous pour installer et déployer le site sur le conteneur `serveurWebIUT`.

1. **Cloner le dépôt dans votre dossier public_html :**
   ```bash
   git clone https://gitlabinfo.iutmontp.univ-montp2.fr/sae3a/projets/benazzouza-dupinn-marzewskia-perlesa/sae3a-base.git
   ```

Dans le dossier src/Configuration faire les modifications suivantes (si nécessaire) :

2. **Configuration de la base de données** : Renseigner un login et un mot de passe enfin d'accéder a la base de données.

3. **Configuration du site** : Spécifiez l’URL absolue qui sera assignée au site une fois déployé sur le serveur.

## URL de déploiement

Le site est déployé à l'URL suivant sur webinfo : https://webinfo.iutmontp.univ-montp2.fr/~benazzouza/sae3a-base/web/controleurFrontal.php

## Fonctionnalités principales

Le site web inclut les fonctionnalités suivantes pour les utilisateurs :

1. **Recherche d'étudiant et visualisation de leur dossier** : Un menu de recherche réservé aux enseignants et aux administrateurs qui liste tout les étudiants et qui permet d'avoir accès à leurs dossiers
2. **Système de création et de connexion pour tous les utilisateurs** : Un menu qui permet aux utilisateurs de pouvoir se connecter à leur compte ou de pouvoir en créer un.
3. **Code d'accès pour le partage de résultats** : Les écoles peuvent demander un code d'accès sécurisé afin de pouvoir consulter les résultats de l'étudiant de manière confidentielle.
4. **Génération de PDF pour les avis de poursuite d’études** : Un fichier PDF récapitulatif des avis pour la poursuite d’études peut être généré à partir du dossier de chaque étudiant.
5. **Définition des seuils pour les avis automatiques** : Permet aux administrateurs de mettre à jour les seuils pour les poursuites d'études afin que les avis automatiques reflètent mieux les réalités académiques.
6. **Définition des coefficients pour le calcul des notes** : Permet aux administrateurs de définir les coefficients pour chaque matière et calculer les moyennes des étudiants en fonction de ces coefficients afin d'évaluer leurs performances
7. **Validation par mail** : Permet aux utilisateurs de valider leur compte en cliquant sur un lien envoyé par mail.

## Compléments

Login d'une école : 64 abc  
Login d'un étudiant : 742 abc  
Login d'un administrateur : 1000 1234  
Login d'un enseignant : 2004 abc  

Certaines fonctionnalités du site ne marche pas lorsque déployer sur webinfo pour des raisons inconnus. Mais ces fonctionnalités devraient marcher en local.

## Implication de chaque membre

### - MARZEWSKI Antoni

1. **Pourcentage de participation au code PHP** : 18%
2. **Principales fonctionnalités développées** :
   - **Importation des données depuis un fichier Excel** : Permet d’intégrer facilement des données en masse en important des fichiers Excel.
   - **Génération des avis automatiques** : Produit des avis personnalisés en fonction des résultats et des seuils prédéfinis pour chaque étudiant.
   - **Profil étudiant** : Offre une vue détaillée des informations personnelles de chaque étudiant.
   - **Page recherche** : Permet de rechercher rapidement des étudiants.

### - PERLES Alexi

1. **Pourcentage de participation au code PHP** : 12%
2. **Principales fonctionnalités développées** :
   - **Affichage des courbes de progression des étudiants** : Permet de visualiser l'évolution des performances des étudiants au fil du temps grâce à des courbes.
   - **Définition des seuils pour chaque poursuite d'études** : Offre la possibilité de configurer des seuils personnalisés pour orienter les étudiants vers les poursuites d'études adaptées à leurs résultats.

### - BENAZZOUZ Ayman

1. **Pourcentage de participation au code PHP** : 32%
2. **Principales fonctionnalités développées** :
   - **Validation des comptes par mail** : Intègre un système de confirmation par email pour activer les comptes utilisateurs de manière sécurisée.
   - **Création des comptes utilisateurs** : Permet aux nouveaux utilisateurs de s'inscrire et de créer un compte.
   - **Génération des codes d'accès des étudiants** : Fournit des codes uniques pour que les écoles puissent consulter les dossiers des étudiants en toute confidentialité.
   - **Chat entre écoles et étudiants** : Met en place une messagerie directe pour faciliter la communication entre les écoles et les étudiants.
   - **Gestion des mots de passe** : Inclut un système de chiffrement de mots de passe.
   - **Agrégations** : Inclut un système basique d'agrégation en fonction des notes des étudiants.

### - DUPIN Nathan

1. **Pourcentage de participation au code PHP** : 38%
2. **Principales fonctionnalités développées** :
   - **Génération de PDF pour les avis de poursuite d’études** : Permet de créer automatiquement des documents PDF contenant les avis individualisés pour chaque étudiant.
   - **Connexion/Déconnexion des utilisateurs** : Offre un système sécurisé pour gérer l'accès des utilisateurs avec des sessions protégées.
   - **Gestion des erreurs** : Affiche des messages d'erreur clairs pour l'utilisateur.
   - **Refactoring du code** : Réorganisation du code pour une meilleure lisibilité, modularité et maintenabilité, en suivant les principes SOLID.
```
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
   - Importation des données depuis un fichier Excel
   - Génération des avis automatiques
   - Profil étudiant
   - Page recherche

### - PERLES Alexi

1. **Pourcentage de participation au code PHP** : 12%
2. **Principales fonctionnalités développées** :
   - Affichage des courbes de progression des étudiants
   - Définition des seuils pour chaque poursuite d'études

### - BENAZZOUZ Ayman

1. **Pourcentage de participation au code PHP** : 32%
2. **Principales fonctionnalités développées** :
   - Validation des comptes par mail
   - Création des comptes utilisateurs
   - Génération des codes d'accès des étudiants pour que les écoles puissent consulter les dossiers des étudiants
   - Chat entre écoles et étudiants
   - Mot de passe
   - Agrégations

### - DUPIN Nathan

1. **Pourcentage de participation au code PHP** : 38%
2. **Principales fonctionnalités développées** :
   - Génération de PDF pour les avis de poursuite d’études
   - Connexion/Déconnexion des utilisateurs
   - Sécurisation du site
   - Gestion des erreurs
   - Refactoring du code
   - Cookies/Session

```
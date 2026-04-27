# Bibliothèque Universitaire en Ligne (BUL)

Plateforme web de gestion et consultation de documents numeriques pour les universites.

## Description

BUL (Bibliotheque Universitaire en Ligne) est une application web permettant aux etudiants, enseignants et administrateurs d'acceder a distance aux ressources pedagogiques. Elle centralise les documents, facilite leur recherche, et offre une experience securisee et intuitive.

## Fonctionnalites principales

- Etudiant : creation de compte, authentification, recherche (titre, auteur, categorie, mot-cle), consultation PDF en ligne, telechargement, espace personnel (historique, favoris)
- Enseignant : ajout de supports de cours
- Administrateur : gestion des utilisateurs, gestion des documents (ajout, modification, suppression), tableau de bord

## Technologies utilisees

- Frontend : HTML5, CSS3, JavaScript
- Backend : PHP (ou Node.js)
- Base de donnees : MySQL
- Serveur local : Apache / XAMPP
- Architecture : Client-Serveur

## Conception (UML)

- Diagramme des cas d'utilisation : 3 acteurs (Etudiant, Enseignant, Admin)
- Diagramme de classes : Utilisateur, Document, Emprunt
- Diagramme de sequence : consultation d'un document

## Methodologie Scrum

Le projet suit une approche Scrum avec 4 Sprints :

1. Sprint 1 : Inscription / Connexion
2. Sprint 2 : Recherche de livres
3. Sprint 3 : Lecture PDF / Telechargement
4. Sprint 4 : Espace administrateur

Le Product Backlog est priorise par le Product Owner.

## Architecture globale

- Frontend : interface utilisateur responsive
- Backend : traitement des requetes (recherche, authentification, gestion des docs)
- Base de donnees MySQL : stockage des utilisateurs, documents, emprunts

## Installation (exemple avec XAMPP)

1. Cloner le depot
   git clone https://github.com/votre-utilisateur/bibliotheque-universitaire-en-ligne.git

2. Demarrer XAMPP (Apache + MySQL)

3. Importer la base de donnees
   - Creer une base `bibliotheque`
   - Importer le fichier `database.sql`

4. Configurer la connexion
   - Modifier `config/db.php` avec vos identifiants MySQL

5. Acceder a l'application
   - Placer le projet dans `htdocs`
   - Ouvrir `http://localhost/pfa/public/login.php`

## Equipe

- Iheb Khefifi
- Ousema Fennira
- Yassine Mekki
- Aziz Alwini
- Mohamed Amine Zhiwa

(Projet de fin d'annee - 27 avril 2026)

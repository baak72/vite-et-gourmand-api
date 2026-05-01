🍽️ Vite & Gourmand – API Back-End (Laravel)
📖 Présentation du Projet
Ce dépôt contient le code source de l'API Back-End de l'application web Vite & Gourmand.

Ce projet a été réalisé dans le cadre de l'Évaluation en Cours de Formation (ECF) pour le titre professionnel Concepteur Développeur d'Applications (CDA).

Cette API RESTful a pour objectif de gérer l'ensemble de la logique métier, la persistance des données et la sécurité de l'application. Elle sert de point de communication central pour le Front-End (React) et interagit avec des services Cloud (Firebase).

🔗 Liens Importants
🌐 Application Front-End en production
👉 https://vite-et-gourmand.web.app

💻 Dépôt Front-End (React)
👉 https://github.com/baak72/vite-et-gourmand

📋 Gestion de projet (Kanban – Trello)
👉 https://trello.com/b/qrpkZyqk/projet-vite-gourmand-suivi

🛠️ Architecture & Choix Techniques
Conformément aux exigences du cahier des charges, ce Back-End repose sur une architecture MVC (Modèle-Vue-Contrôleur) structurée autour du framework PHP Laravel, tout en intégrant des concepts d'architecture avancés.

🐘 Cœur de l'API — Laravel 11 & PHP 8
Design Pattern Repository / DAO : Les requêtes SQL complexes (comme le système de filtrage dynamique de la carte) sont isolées dans des classes dédiées (ex: MenuRepository) pour alléger les contrôleurs et respecter le principe de responsabilité unique (SOLID).

ORM Eloquent (Active Record) : Gestion simplifiée des entités et des relations pour les requêtes basiques.

Sanctum : Sécurisation des routes API et gestion de l'authentification par Token pour les SPA (Single Page Applications).

🗄️ Base de Données — MySQL
Base de données relationnelle stricte gérant les Utilisateurs, les Menus, les Commandes, les Thèmes et les Régimes.

Intégrité référentielle assurée par des clés étrangères.

Migrations et Seeders automatisés pour un déploiement rapide des données de test.

☁️ Architecture Hybride & Serverless (Firebase)
L'API délègue les tâches asynchrones à l'écosystème Google Cloud (Firebase) :

Cloud Functions & Nodemailer : Lorsqu'un employé modifie le statut d'une commande via l'API, une fonction Serverless détecte le changement dans la base Firestore et déclenche l'envoi d'un email transactionnel au client, sans impacter les performances du serveur principal.

🚀 Guide de Déploiement Local
L'API n'étant pas déployée sur un serveur distant pour ce MVP, voici la procédure pour l'exécuter et la tester en environnement local.

1️⃣ Prérequis
PHP (version 8.2 ou supérieure)
Composer (Gestionnaire de dépendances PHP)
Un serveur de base de données local (MySQL, MariaDB ou via XAMPP/WAMP/Docker)
Git installé sur votre machine

2️⃣ Installation
Clonez le dépôt :

git clone https://github.com/baak72/vite-et-gourmand-api.git
cd vite-et-gourmand-api

Installez les dépendances du projet :
composer install

3️⃣ Configuration de l'environnement & Sécurité
Copiez le fichier d'exemple pour créer votre fichier d'environnement local :
cp .env.example .env

Générez la clé de chiffrement de l'application :
php artisan key:generate

Configurez l'accès à votre base de données locale dans le fichier .env (remplacez les valeurs par vos identifiants locaux) :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base_locale
DB_USERNAME=votre_identifiant_local
DB_PASSWORD=votre_mot_de_passe_local

4️⃣ Base de données (Migrations & Seeders)
Construisez la structure de la base de données et injectez les données de test (Menus par défaut, compte Admin, etc.) :
php artisan migrate:fresh --seed

5️⃣ Lancement du serveur
Démarrez le serveur de développement local de Laravel :
php artisan serve

L'API sera accessible à l'adresse suivante : [http://127.0.0.1:8000].

🔒 Sécurité Back-End
Authentification par Token : Protection complète des routes privées via le middleware auth:sanctum.

Hachage cryptographique : Tous les mots de passe sont hachés via l'algorithme Bcrypt avant insertion en base.

Protection contre les Injections SQL : Utilisation systématique du Query Builder d'Eloquent et de requêtes préparées (Binding Parameters) dans les Repositories.

Autorisation par Rôles : Validation stricte côté serveur des droits de l'utilisateur (Client, Employé, Admin) avant l'exécution de toute action sensible (ex: Seul un Administrateur peut supprimer un compte employé).

✨ Points Techniques Clés Implémentés
✅ API RESTful : Architecture des routes standardisée (GET, POST, PUT, PATCH, DELETE).

✅ Filtrage Dynamique Multi-critères : Requêtes SQL brutes optimisées via jointures pour filtrer les menus par prix, régimes et thèmes.

✅ Séparation des Responsabilités : Utilisation de l'injection de dépendances pour lier les interfaces et les classes (Repositories).

✅ Gestion des Relations Complexes : Modélisation des liaisons entre les Menus, les Commandes et les Clients.

Réalisé par Barakat Mohamed Kassim - Session Juin/Juillet 2026 - STUDI
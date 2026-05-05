README.md
 Site de gestion RFID + météo (BTS CIEL)

Ce projet est une interface web développée en PHP permettant de gérer des badges RFID et des utilisateurs, en lien avec un système embarqué (Arduino + Raspberry Pi).

 Fonctionnalités
 Authentification
Connexion utilisateur via identifiant / mot de passe
Gestion de session
Déconnexion
 Gestion des badges RFID
Ajout d’un badge (Tag RFID + nom)
Suppression d’un badge
Affichage de la liste des badges
 Gestion des utilisateurs (admin uniquement)
Ajout d’un utilisateur
Suppression d’un utilisateur
Protection des comptes sensibles (admin, utilisateur)
 Lien avec le projet global

Ce site est connecté à une base de données MySQL utilisée par :

Le Raspberry Pi → vérifie les badges RFID
L’Arduino → contrôle l’accès (porte / relais)

 Lorsqu’un badge est scanné :

Le Raspberry Pi vérifie le tag dans la base
Le site permet de gérer ces tags (ajout / suppression)
 Technologies utilisées
PHP
MySQL
HTML / CSS
Sessions PHP
 Structure
site-meteo/
|── login.php
|── test.php
|── style.css
|── README.md
 Remarques : 
 
Les mots de passe sont actuellement stockés en clair (à améliorer, ex : Hash du mot de passe)

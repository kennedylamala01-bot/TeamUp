<?php
session_start();
include 'db_connect.php';

// Sécurité : Il faut être connecté pour voir les détails
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TeamUp - Détails du Projet</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #075e54; padding-bottom: 10px; margin-bottom: 20px; color: #075e54; }
        .content { line-height: 1.6; color: #333; }
        .feature-list { list-style: none; padding: 0; }
        .feature-list li { background: #e8f5e9; margin: 10px 0; padding: 15px; border-radius: 8px; border-left: 5px solid #2e7d32; }
        .btn-back { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #075e54; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-back:hover { background: #0b4a42; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>ℹ️ Détails du Projet TeamUp</h1>
    </div>

    <div class="content">
        <p>Bienvenue dans l'espace technique de <strong>TeamUp</strong>. Ce projet est une plateforme de communication collaborative conçue pour faciliter les échanges en groupe.</p>
        
        <h3>🚀 Fonctionnalités principales :</h3>
        <ul class="feature-list">
            <li><strong>Gestion des Sessions :</strong> Authentification sécurisée des utilisateurs (Connexion/Inscription).</li>
            <li><strong>Espaces de Discussion :</strong> Création de catégories et de groupes de discussion en temps réel.</li>
            <li><strong>Administration :</strong> Les créateurs de groupes ont le statut de "Patron" et peuvent gérer leurs membres.</li>
            <li><strong>Base de données :</strong> Stockage structuré des utilisateurs, des messages et des appartenances.</li>
        </ul>

        <h3>🛠 Technologies utilisées :</h3>
        <p>Ce projet utilise <strong>PHP 8</strong> pour la logique serveur, <strong>MySQL</strong> pour le stockage des données, et un design <strong>CSS moderne</strong> inspiré des meilleures applications de messagerie.</p>
    </div>

    <a href="choix.php" class="btn-back">⬅ Retour au menu</a>
</div>

</body>
</html>
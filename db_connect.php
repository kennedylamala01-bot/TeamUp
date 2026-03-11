<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "teamup_db";

// 1. Connexion à la base de données
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

// 2. Démarrage de la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Initialisation des variables par défaut
$is_dark = ""; 

// 4. Actions si l'utilisateur est connecté
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    // MISE À JOUR DE L'ACTIVITÉ (Présence en ligne)
    // Note : Assure-toi que la colonne 'derniere_activite' existe bien
    mysqli_query($conn, "UPDATE utilisateurs SET derniere_activite = NOW() WHERE id = $uid");

    // RÉCUPÉRATION DU MODE SOMBRE
    $res_t = mysqli_query($conn, "SELECT mode_sombre FROM utilisateurs WHERE id = $uid");
    if ($res_t) {
        $data_t = mysqli_fetch_assoc($res_t);
        if (isset($data_t['mode_sombre']) && $data_t['mode_sombre'] == 1) {
            $is_dark = "dark-mode";
        }
    }
}
?>
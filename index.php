<?php
session_start();
// Si l'utilisateur est déjà connecté, il va au choix, sinon à la connexion
if (isset($_SESSION['user_id'])) {
    header("Location: choix.php");
} else {
    header("Location: connexion.php");
}
exit();
?>
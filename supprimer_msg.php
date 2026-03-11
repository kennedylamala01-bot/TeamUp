<?php
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$user_id = $_SESSION['user_id'];
$msg_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$ami_id = isset($_GET['ami_id']) ? intval($_GET['ami_id']) : 0;

if ($msg_id > 0) {
    // Sécurité : On vérifie que celui qui supprime est bien l'auteur du message
    $sql = "DELETE FROM messages_prives WHERE id = $msg_id AND expediteur_id = $user_id";
    mysqli_query($conn, $sql);
}

// Retour automatique au chat
header("Location: chat_prive.php?ami_id=$ami_id");
exit();
?>
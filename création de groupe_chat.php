<?php
session_start();
// Connexion directe pour éviter les erreurs de variable $conn indéfinie
$conn = mysqli_connect("localhost", "root", "", "teamup_db");

$user_id = $_SESSION['user_id'];
$groupe_id = $_GET['id'];

// 1. RÉCUPÉRER LES INFOS DU GROUPE
$info_query = mysqli_query($conn, "SELECT nom, createur_id FROM categories WHERE id = $groupe_id");
$g_info = mysqli_fetch_assoc($info_query);

// 2. VÉRIFICATION DU PATRON (On vérifie si l'utilisateur actuel est le créateur)
$est_le_patron = ($g_info['createur_id'] == $user_id);

// --- LOGIQUE : AJOUTER UN MEMBRE ---
if (isset($_POST['ajouter_ami'])) {
    $nom_ami = mysqli_real_escape_string($conn, $_POST['nom_ami']);
    $u_res = mysqli_query($conn, "SELECT id FROM utilisateurs WHERE nom = '$nom_ami'");
    if($u = mysqli_fetch_assoc($u_res)) {
        $id_ami = $u['id'];
        mysqli_query($conn, "INSERT IGNORE INTO appartenance_groupe (utilisateur_id, groupe_id) VALUES ($id_ami, $groupe_id)");
    }
}

// --- LOGIQUE : RETIRER UN MEMBRE ---
if (isset($_GET['retirer'])) {
    $id_retirer = $_GET['retirer'];
    mysqli_query($conn, "DELETE FROM appartenance_groupe WHERE utilisateur_id = $id_retirer AND groupe_id = $groupe_id");
    header("Location: groupe_chat.php?id=$groupe_id");
    exit();
}

// --- LOGIQUE : ENVOYER MESSAGE ---
if (isset($_POST['envoyer'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO taches (category_id, description, auteur_id, date_pub) VALUES ($groupe_id, '$msg', $user_id, NOW())");
    header("Location: groupe_chat.php?id=$groupe_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>WhatsApp - <?php echo $g_info['nom']; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #e5ddd5; margin: 0; padding-bottom: 80px; }
        
        /* HEADER AVEC RETOUR */
        .header { background: #075e54; color: white; padding: 10px 15px; position: sticky; top: 0; z-index: 1000; display: flex; align-items: center; gap: 15px; }
        .back-btn { text-decoration: none; color: white; font-size: 24px; font-weight: bold; }
        
        /* PANNEAU ADMIN (Style épuré) */
        .admin-section { background: #fff; padding: 10px; border-bottom: 1px solid #ccc; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .member-chip { display: inline-block; background: #f0f0f0; padding: 5px 10px; border-radius: 15px; margin: 5px; font-size: 13px; }
        .remove-link { color: #ff5c5c; text-decoration: none; margin-left: 5px; font-weight: bold; }

        /* CHAT */
        .chat-container { max-width: 800px; margin: 20px auto; padding: 10px; display: flex; flex-direction: column; }
        .bubble { padding: 8px 12px; border-radius: 10px; margin-bottom: 10px; max-width: 75%; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.1); line-height: 1.4; }
        .mine { background: #dcf8c6; align-self: flex-end; }
        .others { background: white; align-self: flex-start; }
        
        /* FOOTER ENVOI */
        .footer { position: fixed; bottom: 0; width: 100%; background: #f0f0f0; padding: 10px; display: flex; justify-content: center; box-sizing: border-box; }
        .input-area { width: 100%; max-width: 800px; display: flex; gap: 10px; }
        input[type="text"] { flex: 1; border: none; padding: 12px; border-radius: 25px; outline: none; }
        .btn-send { background: #075e54; color: white; border: none; padding: 10px 20px; border-radius: 25px; cursor: pointer; }
    </style>
</head>
<body>

<div class="header">
    <a href="mes_groupes.php" class="back-btn">←</a>
    <div>
        <h3 style="margin: 0;"><?php echo $g_info['nom']; ?></h3>
        <small>Groupe de discussion</small>
    </div>
</div>

<?php if($est_le_patron): ?>
<div class="admin-section">
    <form method="POST" style="display: flex; gap: 10px; margin-bottom: 10px;">
        <input type="text" name="nom_ami" placeholder="Nom de l'étudiant à ajouter..." style="border:1px solid #ccc; width: 250px; padding: 8px; border-radius: 5px;">
        <button type="submit" name="ajouter_ami" style="background: #25d366; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">AJOUTER</button>
    </form>
    
    <div style="font-size: 13px; color: #666;">
        <strong>Membres :</strong>
        <?php
        $m_res = mysqli_query($conn, "SELECT u.id, u.nom FROM utilisateurs u JOIN appartenance_groupe a ON u.id = a.utilisateur_id WHERE a.groupe_id = $groupe_id");
        while($m = mysqli_fetch_assoc($m_res)) {
            echo '<span class="member-chip">👤 ' . $m['nom'];
            if($m['id'] != $user_id) {
                echo ' <a href="groupe_chat.php?id='.$groupe_id.'&retirer='.$m['id'].'" class="remove-link" onclick="return confirm(\'Retirer ce membre ?\')">×</a>';
            }
            echo '</span>';
        }
        ?>
    </div>
</div>
<?php endif; ?>

<div class="chat-container">
    <?php
    $msgs = mysqli_query($conn, "SELECT t.*, u.nom FROM taches t JOIN utilisateurs u ON t.auteur_id = u.id WHERE t.category_id = $groupe_id ORDER BY t.date_pub ASC");
    while($m = mysqli_fetch_assoc($msgs)) {
        $is_me = ($m['auteur_id'] == $user_id);
        $side = $is_me ? "mine" : "others";
        ?>
        <div class="bubble <?php echo $side; ?>">
            <span style="font-weight: bold; color: #075e54; font-size: 0.85em;"><?php echo $is_me ? "Moi" : $m['nom']; ?></span><br>
            <?php echo $m['description']; ?>
            <span style="display: block; text-align: right; font-size: 0.7em; color: #888; margin-top: 5px;">
                <?php echo date('H:i', strtotime($m['date_pub'])); ?>
            </span>
        </div>
    <?php } ?>
</div>

<div class="footer">
    <form method="POST" class="input-area">
        <input type="text" name="message" placeholder="Taper un message" autocomplete="off" required>
        <button type="submit" name="envoyer" class="btn-send">➤</button>
    </form>
</div>

</body>
</html>
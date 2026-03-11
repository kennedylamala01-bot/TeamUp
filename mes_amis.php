<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// SÉCURITÉ : Le Gardien
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

include 'db_connect.php'; 
$user_id = $_SESSION['user_id'];
$message = "";

// --- ACTION : AJOUTER UN AMI DANS LA BASE ---
if (isset($_GET['ajouter_id'])) {
    $ami_id = intval($_GET['ajouter_id']);
    mysqli_query($conn, "INSERT IGNORE INTO relations_amis (utilisateur_id, ami_id) VALUES ($user_id, $ami_id)");
    $message = "✅ Ami ajouté !";
}

// --- LOGIQUE DE RECHERCHE ---
$search_res = null;
if (isset($_POST['rechercher'])) {
    $nom = mysqli_real_escape_string($conn, $_POST['nom_ami']);
    $search_res = mysqli_query($conn, "SELECT id, nom, avatar FROM utilisateurs WHERE nom LIKE '%$nom%' AND id != $user_id");
}

// --- RÉCUPÉRATION DE LA LISTE D'AMIS AVEC COMPTEUR DE MESSAGES NON LUS ---
$sql_amis = "SELECT u.id, u.nom, u.avatar, u.derniere_activite,
            (SELECT COUNT(*) FROM messages_prives WHERE expediteur_id = u.id AND destinataire_id = $user_id AND lu = 0) as nb_non_lus
            FROM utilisateurs u 
            INNER JOIN relations_amis r ON u.id = r.ami_id 
            WHERE r.utilisateur_id = $user_id";
$mes_amis = mysqli_query($conn, $sql_amis);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Amis - TeamUp</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #121212; color: #e9edef; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: auto; }
        .btn-back { display: inline-block; text-decoration: none; color: #00a884; font-weight: bold; margin-bottom: 20px; }
        .card { background: #1e1e1e; padding: 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); margin-bottom: 20px; }
        
        .search-box { display: flex; gap: 10px; }
        .search-box input { flex: 1; padding: 12px; border-radius: 25px; border: none; background: #2a3942; color: white; outline: none; }
        .btn-search { background: #00a884; border: none; color: white; padding: 10px 15px; border-radius: 50%; cursor: pointer; }

        .user-row { display: flex; align-items: center; gap: 15px; padding: 12px 0; border-bottom: 1px solid #333; }
        .avatar-wrapper { position: relative; }
        .avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; background: #333; }
        
        /* Point en ligne/hors ligne */
        .status-dot { position: absolute; bottom: 2px; right: 2px; width: 12px; height: 12px; border-radius: 50%; border: 2px solid #1e1e1e; }
        
        /* Pastille notification message */
        .badge-msg { background: #ff5c5c; color: white; border-radius: 10px; padding: 2px 8px; font-size: 11px; font-weight: bold; margin-left: 10px; }
        
        .btn-action { text-decoration: none; font-weight: bold; padding: 8px 15px; border-radius: 20px; font-size: 13px; margin-left: auto; }
        .btn-add { background: #202c33; color: #00a884; border: 1px solid #00a884; }
        .btn-chat { background: #00a884; color: white; }
    </style>
</head>
<body>

<div class="container">
    <a href="choix.php" class="btn-back">⬅ Retour au Menu</a>

    <div class="card">
        <h3 style="margin-top:0;">Trouver quelqu'un</h3>
        <form method="POST" class="search-box">
            <input type="text" name="nom_ami" placeholder="Rechercher un nom..." required>
            <button type="submit" name="rechercher" class="btn-search">🔍</button>
        </form>

        <?php if ($search_res): ?>
            <div style="margin-top:15px;">
                <?php while($u = mysqli_fetch_assoc($search_res)): ?>
                    <div class="user-row">
                        <img src="avatars/<?php echo $u['avatar'] ?: 'default.png'; ?>" class="avatar">
                        <span><?php echo htmlspecialchars($u['nom']); ?></span>
                        <a href="mes_amis.php?ajouter_id=<?php echo $u['id']; ?>" class="btn-action btn-add">➕ Ajouter</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 style="margin-top:0; color:#00a884;">Mes Discussions</h3>
        <?php if(mysqli_num_rows($mes_amis) > 0): ?>
            <?php while($a = mysqli_fetch_assoc($mes_amis)): 
                $online = (time() - strtotime($a['derniere_activite']) < 300);
            ?>
                <div class="user-row">
                    <div class="avatar-wrapper">
                        <img src="avatars/<?php echo $a['avatar'] ?: 'default.png'; ?>" class="avatar">
                        <span class="status-dot" style="background: <?php echo $online ? '#25d366' : '#94a3b8'; ?>;"></span>
                    </div>
                    
                    <div style="flex:1;">
                        <strong style="display:inline-block;"><?php echo htmlspecialchars($a['nom']); ?></strong>
                        <?php if($a['nb_non_lus'] > 0): ?>
                            <span class="badge-msg"><?php echo $a['nb_non_lus']; ?></span>
                        <?php endif; ?>
                        <small style="display:block; color: <?php echo $online ? '#25d366' : '#94a3b8'; ?>;">
                            <?php echo $online ? 'En ligne' : 'Hors ligne'; ?>
                        </small>
                    </div>
                    <a href="chat_prive.php?ami_id=<?php echo $a['id']; ?>" class="btn-action btn-chat">Discuter</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; opacity:0.5;">Aucun ami dans votre liste.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
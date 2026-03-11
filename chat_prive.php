<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id'])) { header("Location: connexion.php"); exit(); }

include 'db_connect.php'; 
$user_id = $_SESSION['user_id'];
$ami_id = isset($_GET['ami_id']) ? intval($_GET['ami_id']) : 0;

if ($ami_id == 0) { die("Erreur : Aucun ami sélectionné."); }

// 2. MARQUER COMME LU (Pour enlever le point rouge chez l'autre)
mysqli_query($conn, "UPDATE messages_prives SET lu = 1 WHERE expediteur_id = $ami_id AND destinataire_id = $user_id AND lu = 0");

// 3. INFOS AMI & MOI
$res_ami = mysqli_query($conn, "SELECT * FROM utilisateurs WHERE id = $ami_id");
$ami = mysqli_fetch_assoc($res_ami);
$u_res = mysqli_query($conn, "SELECT avatar FROM utilisateurs WHERE id = $user_id");
$moi = mysqli_fetch_assoc($u_res);

// 4. LOGIQUE D'ENVOI (Texte + Fichier)
if (isset($_POST['envoyer'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $nom_fichier = "";

    // Gestion du fichier/photo
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === 0) {
        $nom_fichier = time() . "_" . basename($_FILES['fichier']['name']);
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES['fichier']['tmp_name'], "uploads/" . $nom_fichier);
    }

    if (!empty($msg) || !empty($nom_fichier)) {
        $sql = "INSERT INTO messages_prives (expediteur_id, destinataire_id, message, fichier, lu) 
                VALUES ($user_id, $ami_id, '$msg', '$nom_fichier', 0)";
        mysqli_query($conn, $sql);
        header("Location: chat_prive.php?ami_id=$ami_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chat avec <?php echo htmlspecialchars($ami['nom']); ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #0b141a; color: #e9edef; }
        .header { background: #202c33; padding: 10px 15px; display: flex; align-items: center; position: sticky; top:0; z-index:100; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 12px; }
        
        .chat-area { padding: 20px; display: flex; flex-direction: column; gap: 10px; padding-bottom: 80px; }
        .bubble { padding: 8px 12px; border-radius: 8px; max-width: 70%; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.3); }
        .me { background: #005c4b; align-self: flex-end; border-top-right-radius: 0; }
        .others { background: #202c33; align-self: flex-start; border-top-left-radius: 0; }

        .img-msg { max-width: 100%; border-radius: 5px; margin-top: 5px; display: block; }
        .file-link { color: #34b7f1; text-decoration: none; font-size: 13px; display: block; margin-top: 5px; }
        
        .meta { display: flex; justify-content: flex-end; align-items: center; gap: 5px; margin-top: 4px; font-size: 10px; opacity: 0.7; }
        .delete-btn { color: #ff5c5c; text-decoration: none; margin-left: 5px; }

        .footer { position: fixed; bottom: 0; width: 100%; background: #202c33; padding: 10px; display: flex; align-items: center; gap: 8px; box-sizing: border-box; }
        .footer input[type="text"] { flex: 1; background: #2a3942; border: none; padding: 12px; border-radius: 20px; color: white; outline: none; }
        .file-input-label { cursor: pointer; color: #8696a0; font-size: 20px; }
        .btn-send { background: none; border: none; color: #00a884; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>

<div class="header">
    <a href="mes_amis.php" style="color:#00a884; text-decoration:none; margin-right:15px; font-size:20px;">⬅</a>
    <img src="avatars/<?php echo $ami['avatar'] ?: 'default.png'; ?>" class="avatar">
    <strong><?php echo htmlspecialchars($ami['nom']); ?></strong>
</div>

<div class="chat-area">
    <?php
    $sql = "SELECT * FROM messages_prives 
            WHERE (expediteur_id = $user_id AND destinataire_id = $ami_id) 
            OR (expediteur_id = $ami_id AND destinataire_id = $user_id) 
            ORDER BY date_envoi ASC";
    $msgs = mysqli_query($conn, $sql);
    while($m = mysqli_fetch_assoc($msgs)):
        $is_me = ($m['expediteur_id'] == $user_id);
    ?>
        <div class="bubble <?php echo $is_me ? 'me' : 'others'; ?>">
            <?php if(!empty($m['message'])) echo htmlspecialchars($m['message']); ?>

            <?php if(!empty($m['fichier'])): 
                $ext = pathinfo($m['fichier'], PATHINFO_EXTENSION);
                if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])): ?>
                    <img src="uploads/<?php echo $m['fichier']; ?>" class="img-msg">
                <?php else: ?>
                    <a href="uploads/<?php echo $m['fichier']; ?>" class="file-link" target="_blank">📄 Fichier .<?php echo $ext; ?></a>
                <?php endif; ?>
            <?php endif; ?>

            <div class="meta">
                <?php echo date('H:i', strtotime($m['date_envoi'])); ?>
                <?php if($is_me): ?>
                    <span style="color: <?php echo ($m['lu'] == 1) ? '#34b7f1' : '#8696a0'; ?>;">
                        <?php echo ($m['lu'] == 1) ? '✔✔' : '✔'; ?>
                    </span>
                    <a href="supprimer_msg.php?id=<?php echo $m['id']; ?>&ami_id=<?php echo $ami_id; ?>" class="delete-btn" onclick="return confirm('Supprimer ?')">🗑</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<form method="POST" enctype="multipart/form-data" class="footer">
    <label class="file-input-label">
        📎 <input type="file" name="fichier" style="display:none;">
    </label>
    <input type="text" name="message" placeholder="Message..." autocomplete="off">
    <button type="submit" name="envoyer" class="btn-send">➤</button>
</form>

<script> window.scrollTo(0, document.body.scrollHeight); </script>
</body>
</html>
<?php
session_start();
include 'db_connect.php'; // Gère $conn et la derniere_activite

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$groupe_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. SUPPRESSION DE MESSAGE
if (isset($_GET['del'])) {
    $id_msg = intval($_GET['del']);
    mysqli_query($conn, "DELETE FROM taches WHERE id = $id_msg AND auteur_id = $user_id");
    header("Location: groupe_chat.php?id=$groupe_id");
    exit();
}

// 2. ENVOI DE MESSAGE ET/OU FICHIER
if (isset($_POST['envoyer'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $nom_fichier = "";

    if (!empty($_FILES['joint']['name'])) {
        $nom_fichier = time() . "_" . basename($_FILES['joint']['name']);
        move_uploaded_file($_FILES['joint']['tmp_name'], "uploads/" . $nom_fichier);
    }

    if (!empty($msg) || !empty($nom_fichier)) {
        $sql = "INSERT INTO taches (category_id, description, auteur_id, fichier, date_pub) 
                VALUES ($groupe_id, '$msg', $user_id, '$nom_fichier', NOW())";
        mysqli_query($conn, $sql);
        header("Location: groupe_chat.php?id=$groupe_id");
        exit();
    }
}

$g_res = mysqli_query($conn, "SELECT nom FROM categories WHERE id = $groupe_id");
$g_info = mysqli_fetch_assoc($g_res);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chat - <?php echo htmlspecialchars($g_info['nom']); ?></title>
    <style>
        body { font-family: sans-serif; background: #e5ddd5; margin: 0; padding-bottom: 80px; }
        .header { background: #072410; color: white; padding: 10px 15px; position: sticky; top: 0; z-index: 100; display: flex; align-items: center; }
        .container { max-width: 700px; margin: auto; padding: 10px; display: flex; flex-direction: column; }
        
        .msg-box { display: flex; gap: 8px; margin-bottom: 12px; align-items: flex-end; }
        .me-box { flex-direction: row-reverse; }
        
        .avatar { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; }
        .bubble { padding: 10px; border-radius: 12px; max-width: 70%; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .me { background: #dcf8c6; border-bottom-right-radius: 0; }
        .others { background: white; border-bottom-left-radius: 0; }
        
        .footer { position: fixed; bottom: 0; width: 100%; background: #f0f0f0; padding: 10px; display: flex; justify-content: center; }
        .footer form { width: 95%; max-width: 800px; display: flex; align-items: center; background: white; padding: 5px 15px; border-radius: 30px; }
        .footer input[type="text"] { flex: 1; border: none; padding: 10px; outline: none; }
        .btn-send { background: #0813ac; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; }
        .img-msg { max-width: 100%; border-radius: 8px; margin-top: 5px; }
  
  /* Style Mode Sombre */
body.dark-mode { background-color: #121212 !important; color: #ffffff !important; }
.dark-mode .card, .dark-mode .container, .dark-mode .header { background-color: #1e1e1e !important; color: white !important; }
.dark-mode .others { background-color: #2c2c2c !important; color: white !important; }
.dark-mode .me { background-color: #054d44 !important; color: white !important; }
.dark-mode input { background-color: #333 !important; color: white !important; border: 1px solid #444 !important; }
  </style>
</head>
<body classe="<?php echo $is_dark; ?>">

<div class="header">
    <a href="mes_groupes.php" style="color:white; text-decoration:none; margin-right:15px; font-size:22px;">⬅</a>
    <h3><?php echo htmlspecialchars($g_info['nom']); ?></h3>
</div>

<div class="container">
    <?php
    $res = mysqli_query($conn, "SELECT t.*, u.nom, u.avatar FROM taches t LEFT JOIN utilisateurs u ON t.auteur_id = u.id WHERE t.category_id = $groupe_id ORDER BY t.date_pub ASC");
    while ($m = mysqli_fetch_assoc($res)) {
        $is_me = ($m['auteur_id'] == $user_id);
        ?>
        <div class="msg-box <?php echo $is_me ? 'me-box' : ''; ?>">
            <img src="avatars/<?php echo $m['avatar'] ?: 'default.png'; ?>" class="avatar">
            <div class="bubble <?php echo $is_me ? 'me' : 'others'; ?>">
                <small style="color:#075e54; font-weight:bold;"><?php echo htmlspecialchars($m['nom']); ?></small><br>
                
                <?php if(!empty($m['description'])) echo htmlspecialchars($m['description']); ?>
                
                <?php if(!empty($m['fichier'])): 
                    $ext = strtolower(pathinfo($m['fichier'], PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg','jpeg','png','gif'])): ?>
                        <br><img src="uploads/<?php echo $m['fichier']; ?>" class="img-msg">
                    <?php else: ?>
                        <br><a href="uploads/<?php echo $m['fichier']; ?>" target="_blank" style="font-size:12px; color:#2563eb;">📄 Fichier joint</a>
                    <?php endif; 
                endif; ?>

                <?php if($is_me): ?>
                    <br><a href="?id=<?php echo $groupe_id; ?>&del=<?php echo $m['id']; ?>" style="color:red; font-size:9px; text-decoration:none;" onclick="return confirm('Supprimer ?')">Supprimer</a>
                <?php endif; ?>
            </div>
        </div>
    <?php } ?>
</div>

<div class="footer">
    <form method="POST" enctype="multipart/form-data">
        <label style="cursor:pointer; margin-right:10px;">
            <span style="font-size:20px;">📎</span>
            <input type="file" name="joint" style="display:none;">
        </label>
        <input type="text" name="message" placeholder="Message..." autocomplete="off">
        <button type="submit" name="envoyer" class="btn-send">➤</button>
    </form>
</div>

</body>
</html>
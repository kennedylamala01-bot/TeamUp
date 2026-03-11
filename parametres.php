<?php
// 1. Sécurité et Connexion
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

include 'db_connect.php'; 
$user_id = $_SESSION['user_id'];
$message = "";

// --- LOGIQUE : MODIFIER LA PHOTO DE PROFIL ---
if (isset($_POST['update_avatar']) && isset($_FILES['avatar'])) {
    if ($_FILES['avatar']['error'] === 0) {
        $nom_photo = time() . "_" . basename($_FILES['avatar']['name']);
        $cible = "avatars/" . $nom_photo;

        // Créer le dossier s'il n'existe pas
        if (!is_dir('avatars')) { mkdir('avatars', 0777, true); }

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $cible)) {
            mysqli_query($conn, "UPDATE utilisateurs SET avatar = '$nom_photo' WHERE id = $user_id");
            $message = "✅ Photo de profil mise à jour !";
        } else {
            $message = "❌ Erreur lors du téléchargement.";
        }
    }
}

// --- LOGIQUE : MODIFIER LE NOM D'UTILISATEUR ---
if (isset($_POST['update_name'])) {
    $nouveau_nom = mysqli_real_escape_string($conn, $_POST['nom']);
    if (!empty($nouveau_nom)) {
        mysqli_query($conn, "UPDATE utilisateurs SET nom = '$nouveau_nom' WHERE id = $user_id");
        $message = "✅ Nom mis à jour !";
    }
}

// --- LOGIQUE : CHANGER LE MODE (DARK/LIGHT) ---
if (isset($_POST['toggle_dark'])) {
    $nouveau_mode = ($is_dark == "dark-mode") ? 0 : 1;
    mysqli_query($conn, "UPDATE utilisateurs SET mode_sombre = $nouveau_mode WHERE id = $user_id");
    header("Location: parametres.php");
    exit();
}

// --- LOGIQUE : CHANGER LE MOT DE PASSE ---
if (isset($_POST['update_password'])) {
    $mdp = mysqli_real_escape_string($conn, $_POST['new_password']);
    if (!empty($mdp)) {
        mysqli_query($conn, "UPDATE utilisateurs SET mot_de_passe = '$mdp' WHERE id = $user_id");
        $message = "✅ Mot de passe mis à jour !";
    }
}

// 2. Récupération des infos fraîches
$res = mysqli_query($conn, "SELECT * FROM utilisateurs WHERE id = $user_id");
$u = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres Profil</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 20px; transition: 0.3s; }
        .dark-mode { background: #121212 !important; color: white !important; }
        
        .container { max-width: 450px; margin: auto; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .dark-mode .container { background: #1e1e1e; border: 1px solid #333; }

        .profile-header { text-align: center; margin-bottom: 20px; }
        .avatar-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #25d366; }
        
        .section { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .dark-mode .section { border-bottom: 1px solid #333; }

        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input[type="text"], input[type="password"], input[type="file"] { width: 93%; padding: 10px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #ddd; }
        .dark-mode input { background: #2a3942; color: white; border: 1px solid #444; }

        .btn { width: 100%; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.2s; }
        .btn-save { background: #25d366; color: white; margin-top: 5px; }
        .btn-theme { background: #333; color: white; margin-top: 10px; }
        .dark-mode .btn-theme { background: #f0f0f0; color: #121212; }
    </style>
</head>
<body class="<?php echo $is_dark; ?>">

<div class="container">
    <a href="choix.php" style="text-decoration:none; color:#075e54; font-weight:bold;">⬅ Retour</a>
    <h2 style="text-align:center; color:#075e54;">Paramètres Profil</h2>

    <?php if($message) echo "<p style='color:#25d366; text-align:center; font-weight:bold;'>$message</p>"; ?>

    <div class="profile-header">
        <img src="avatars/<?php echo $u['avatar'] ?: 'default.png'; ?>" class="avatar-img">
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="avatar" accept="image/*" required>
            <button type="submit" name="update_avatar" class="btn btn-save">Changer la photo</button>
        </form>
    </div>

    <div class="section">
        <form method="POST">
            <label>Votre Nom :</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($u['nom']); ?>" required>
            <button type="submit" name="update_name" class="btn btn-save">Enregistrer le nom</button>
        </form>
    </div>

    <div class="section">
        <label>Apparence :</label>
        <form method="POST">
            <button type="submit" name="toggle_dark" class="btn btn-theme">
                <?php echo ($is_dark == "dark-mode") ? "☀️ Passer au Mode Clair" : "🌙 Passer au Mode Sombre"; ?>
            </button>
        </form>
    </div>

    <div class="section">
        <form method="POST">
            <label>Sécurité (Mot de passe) :</label>
            <input type="password" name="new_password" placeholder="Nouveau mot de passe...">
            <button type="submit" name="update_password" class="btn btn-save">Changer le mot de passe</button>
        </form>
    </div>
</div>

</body>
</html>
<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_nom = $_SESSION['user_nom'];

// On récupère le thème (sombre ou clair) pour l'afficher ici aussi
$res_u = mysqli_query($conn, "SELECT mode_sombre FROM utilisateurs WHERE id = $user_id");
$u_data = mysqli_fetch_assoc($res_u);
$theme_class = ($u_data['mode_sombre'] == 1) ? "dark-mode" : "";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TeamUp - Menu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; transition: 0.3s; background: #f0f2f5; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        
        /* STYLE MODE SOMBRE */
        .dark-mode { background: #121212; color: white; }
        .dark-mode .container { background: #1e1e1e; color: white; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        .dark-mode h1 { color: #25d366; }

        .container { text-align: center; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h1 { color: #075e54; margin-bottom: 30px; }
        
        .menu-grid { display: grid; gap: 15px; }
        
        .choice-btn { 
            display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 15px; background: #2563eb; color: white; 
            text-decoration: none; border-radius: 10px; font-weight: bold; transition: 0.3s; 
        }
        .choice-btn:hover { transform: translateY(-3px); filter: brightness(1.1); }
        
        /* Couleur différente pour les paramètres */
        .btn-params { background: #607d8b; }
        .btn-groupes { background: #25d366; }

        .logout-btn { display: inline-block; margin-top: 25px; color: #ff4757; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body class="<?php echo $theme_class; ?>">

    <div class="container">
        <h2>Salut, <?php echo htmlspecialchars($user_nom); ?> 👋</h2>

        <div class="menu-grid">
            <a href="mes_groupes.php" class="choice-btn btn-groupes">
                <span>💬</span> Mes Groupes
            </a>
            
            <a href="mes_amis.php" class="choice-btn" style="background: #3b5998;">
                <span>👤</span> Discuter en Privé
            </a>

            <a href="parametres.php" class="choice-btn btn-params">
                <span>⚙️</span> Paramètres du compte
            </a>
        </div>

        <a href="deconnexion.php" class="logout-btn">Déconnexion</a>
    </div>

</body>
</html>
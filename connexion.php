<?php
session_start();
include 'db_connect.php';

$erreur = "";
if (isset($_POST['connexion'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mdp = $_POST['mot_de_passe'];

    $res = mysqli_query($conn, "SELECT * FROM utilisateurs WHERE email = '$email' AND mot_de_passe = '$mdp'");
    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        header("Location: choix.php");
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>TeamUp - Connexion</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 320px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #075e54; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .err { color: red; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align: center; color: #075e54;">Connexion</h2>
        <?php if($erreur) echo "<p class='err'>$erreur</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit" name="connexion">SE CONNECTER</button>
        </form>
        <p style="text-align: center;"><a href="inscription.php">Créer un compte</a></p>
    </div>
</body>
</html>
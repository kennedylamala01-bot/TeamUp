<?php
session_start();

// 1. PROTECTION : Si pas connecté, retour à la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

// 2. CONNEXION : On définit $conn AVANT de l'utiliser
$conn = mysqli_connect("localhost", "root", "", "teamup_db");

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// 3. RÉCUPÉRATION de l'ID utilisateur pour la requête
$user_id = $_SESSION['user_id'];

// Logique de création de groupe
if (isset($_POST['creer_groupe'])) {
    $nom_grp = mysqli_real_escape_string($conn, $_POST['nom_groupe']);
    $sql = "INSERT INTO categories (nom, createur_id) VALUES ('$nom_grp', $user_id)";
    if (mysqli_query($conn, $sql)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO appartenance_groupe (utilisateur_id, groupe_id) VALUES ($user_id, $new_id)");
        header("Location: mes_groupes.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Groupes</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .group-item { display: flex; justify-content: space-between; padding: 15px; border-bottom: 1px solid #eee; align-items: center; }
        .badge-patron { background: #ff4757; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: bold; margin-left: 10px; }
        .btn-entrer { text-decoration: none; color: #2563eb; font-weight: bold; }
        input[type="text"] { padding: 8px; width: 70%; border: 1px solid #ddd; border-radius: 5px; }
        .btn-creer { padding: 8px 15px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; }
    
    /* Style Mode Sombre */
body.dark-mode { background-color: #121212 !important; color: #ffffff !important; }
.dark-mode .card, .dark-mode .container, .dark-mode .header { background-color: #1e1e1e !important; color: white !important; }
.dark-mode .others { background-color: #2c2c2c !important; color: white !important; }
.dark-mode .me { background-color: #054d44 !important; color: white !important; }
.dark-mode input { background-color: #333 !important; color: white !important; border: 1px solid #444 !important; }
    </style>
</head>
<body class="<?php echo $is_dark; ?>">

<div class="container">
    <a href="index.php" style="text-decoration: none; color: #666;">← Accueil</a>
    
    <h2>Créer un Groupe</h2>
    <form method="POST">
        <input type="text" name="nom_groupe" placeholder="Nom du groupe..." required>
        <button type="submit" name="creer_groupe" class="btn-creer">Créer</button>
    </form>

    <h2 style="margin-top: 30px;">Mes Groupes</h2>
    <?php
    // La requête qui posait problème à la ligne 42
    $query = "SELECT c.* FROM categories c 
              JOIN appartenance_groupe a ON c.id = a.groupe_id 
              WHERE a.utilisateur_id = $user_id";
    
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="group-item">
                <span>
                    <strong><?php echo htmlspecialchars($row['nom']); ?></strong>
                    <?php if ($row['createur_id'] == $user_id): ?>
                        <span class="badge-patron">VOUS ÊTES LE PATRON</span>
                    <?php endif; ?>
                </span>
                <a href="groupe_chat.php?id=<?php echo $row['id']; ?>" class="btn-entrer">Entrer</a>
            </div>
            <?php
        }
    } else {
        echo "<p style='color:#999;'>Vous n'êtes dans aucun groupe.</p>";
    }
    ?>
</div>

</body>
</html>
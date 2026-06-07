<?php
// blog/profil.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

$erreur = '';
$succes = '';

// Récupérer les infos actuelles
$sql = "SELECT prenom, nom, email FROM blog_utilisateurs WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $_SESSION['utilisateur_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (empty($prenom) || empty($nom)) {
        $erreur = 'Le prénom et le nom sont obligatoires.';
    } elseif (!empty($nouveau_mdp) && $nouveau_mdp !== $confirmation) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        // Mettre à jour le profil
        if (!empty($nouveau_mdp)) {
            $mdp_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
            $sql = "UPDATE blog_utilisateurs SET prenom = :prenom, nom = :nom, mot_de_passe = :mdp WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':prenom' => $prenom,
                ':nom' => $nom,
                ':mdp' => $mdp_hash,
                ':id' => $_SESSION['utilisateur_id']
            ]);
        } else {
            $sql = "UPDATE blog_utilisateurs SET prenom = :prenom, nom = :nom WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':prenom' => $prenom,
                ':nom' => $nom,
                ':id' => $_SESSION['utilisateur_id']
            ]);
        }

        // Mettre à jour la session
        $_SESSION['utilisateur_prenom'] = $prenom;
        $_SESSION['utilisateur_nom'] = $nom;

        $succes = 'Profil mis à jour avec succès.';

        // Recharger les infos
        $user['prenom'] = $prenom;
        $user['nom'] = $nom;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon profil - Blog ESTM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .erreur {
            color: red;
            background: #fee;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .succes {
            color: green;
            background: #efe;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .email-info {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            color: #555;
        }

        nav {
            background: #2c3e50;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .user-info {
            color: white;
            float: right;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav>
            <a href="accueil.php">Accueil</a>
            <a href="publier.php">Publier un article</a>
            <a href="mes-articles.php">Mes articles</a>
            <a href="profil.php">Mon profil</a>
            <a href="deconnexion.php">Déconnexion</a>
            <span class="user-info">Bonjour <?= e($_SESSION['utilisateur_prenom']) ?> !</span>
        </nav>

        <h1>Mon profil</h1>

        <?php if ($erreur): ?>
            <div class="erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="succes"><?= e($succes) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= e($user['prenom']) ?>" required>

            <label>Nom</label>
            <input type="text" name="nom" value="<?= e($user['nom']) ?>" required>

            <div class="email-info">
                Email : <?= e($user['email']) ?> (non modifiable)
            </div>

            <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="nouveau_mdp">

            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="confirmation">

            <button type="submit">Mettre à jour</button>
        </form>
    </div>
</body>

</html>
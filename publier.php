<?php
// blog/publier.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

// Vérifier que l'utilisateur est connecté
protegerPage();

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $image_nom = null;

    // Validation
    if (empty($titre) || empty($contenu)) {
        $erreur = 'Le titre et le contenu sont obligatoires.';
    } else {
        // Gestion de l'image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (estImageValide($_FILES['image'])) {
                $image_nom = genererNomImage($_FILES['image']);
                $chemin_destination = 'images/articles/' . $image_nom;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $chemin_destination)) {
                    $erreur = 'Erreur lors de l\'upload de l\'image.';
                }
            } else {
                $erreur = 'Format d\'image non supporté. Utilisez JPG, PNG, WEBP ou GIF.';
            }
        }

        // Si pas d'erreur, insérer l'article
        if (empty($erreur)) {
            $sql = "INSERT INTO blog_articles (titre, contenu, image_couverture, auteur_id) 
                    VALUES (:titre, :contenu, :image, :auteur_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titre' => $titre,
                ':contenu' => $contenu,
                ':image' => $image_nom,
                ':auteur_id' => $_SESSION['utilisateur_id']
            ]);

            $article_id = $pdo->lastInsertId();
            header("Location: article.php?id=$article_id");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Publier un article - Blog ESTM</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
            margin-top: 15px;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        textarea {
            min-height: 200px;
            resize: vertical;
        }

        button {
            padding: 12px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }

        button:hover {
            background: #2980b9;
        }

        .erreur {
            color: red;
            background: #fee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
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

        <h1>Publier un nouvel article</h1>

        <?php if ($erreur): ?>
            <div class="erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Titre *</label>
            <input type="text" name="titre" value="<?= e($_POST['titre'] ?? '') ?>" required>

            <label>Contenu *</label>
            <textarea name="contenu" required><?= e($_POST['contenu'] ?? '') ?></textarea>

            <label>Image de couverture (optionnelle)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">

            <button type="submit">Publier</button>
        </form>

        <a href="accueil.php" class="back">← Retour à l'accueil</a>
    </div>
</body>

</html>
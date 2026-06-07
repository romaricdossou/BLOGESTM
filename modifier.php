<?php
// blog/modifier.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

$article_id = (int) ($_GET['id'] ?? 0);

// Vérifier que l'article existe et appartient à l'utilisateur
$sql = "SELECT * FROM blog_articles WHERE id = :id AND auteur_id = :auteur_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $article_id, ':auteur_id' => $_SESSION['utilisateur_id']]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: accueil.php');
    exit();
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $image_nom = $article['image_couverture'];

    if (empty($titre) || empty($contenu)) {
        $erreur = 'Le titre et le contenu sont obligatoires.';
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (estImageValide($_FILES['image'])) {
                $nouveau_nom = genererNomImage($_FILES['image']);
                $chemin_destination = cheminImageArticle($nouveau_nom);

                if (move_uploaded_file($_FILES['image']['tmp_name'], $chemin_destination)) {
                    supprimerImageArticle($article['image_couverture']);
                    $image_nom = $nouveau_nom;
                } else {
                    $erreur = 'Erreur lors de l\'upload de l\'image.';
                }
            } else {
                $erreur = 'Format d\'image non supporté. Utilisez JPG, PNG, WEBP ou GIF.';
            }
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $erreur = 'Erreur lors de l\'upload de l\'image.';
        }

        if (empty($erreur)) {
            $sql = "UPDATE blog_articles SET titre = :titre, contenu = :contenu, image_couverture = :image WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titre' => $titre,
                ':contenu' => $contenu,
                ':image' => $image_nom,
                ':id' => $article_id
            ]);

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
    <title>Modifier l'article - Blog ESTM</title>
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
        }

        h1 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        textarea {
            min-height: 200px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #f39c12;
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
    </style>
</head>

<body>
    <div class="container">
        <h1>Modifier l'article</h1>

        <?php if ($erreur): ?>
            <div class="erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Titre</label>
            <input type="text" name="titre" value="<?= e($article['titre']) ?>" required>

            <label>Contenu</label>
            <textarea name="contenu" required><?= e($article['contenu']) ?></textarea>

            <?php if (!empty($article['image_couverture'])): ?>
                <label>Image actuelle</label>
                <img src="images/articles/<?= e($article['image_couverture']) ?>" alt="Image actuelle" style="max-width: 100%; margin-top: 10px; border-radius: 5px;">
            <?php endif; ?>

            <label>Nouvelle image de couverture (laisser vide pour conserver l'image actuelle)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">

            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</body>

</html>
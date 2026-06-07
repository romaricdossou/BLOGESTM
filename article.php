<?php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

$article_id = (int) ($_GET['id'] ?? 0);

// Récupérer l'article
$sql = "SELECT a.*, u.prenom, u.nom 
        FROM blog_articles a
        INNER JOIN blog_utilisateurs u ON a.auteur_id = u.id
        WHERE a.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $article_id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: accueil.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= e($article['titre']) ?> - Blog ESTM</title>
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
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .meta {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .contenu {
            line-height: 1.8;
            margin-bottom: 30px;
        }

        img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 15px 0;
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

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav>
            <a href="accueil.php">Accueil</a>
            <?php if (estConnecte()): ?>
                <a href="publier.php">Publier un article</a>
                <a href="mes-articles.php">Mes articles</a>
                <a href="profil.php">Mon profil</a>
                <a href="deconnexion.php">Déconnexion</a>
                <span class="user-info">Bonjour <?= e($_SESSION['utilisateur_prenom']) ?> !</span>
            <?php else: ?>
                <a href="inscription.php">Inscription</a>
                <a href="connexion.php">Connexion</a>
            <?php endif; ?>
        </nav>

        <h1><?= e($article['titre']) ?></h1>

        <div class="meta">
            Publié par <?= e($article['prenom']) ?> <?= e($article['nom']) ?> |
            le <?= date('d/m/Y à H:i', strtotime($article['date_publication'])) ?>
        </div>

        <?php if (!empty($article['image_couverture'])): ?>
            <img src="images/articles/<?= e($article['image_couverture']) ?>" alt="Image de couverture">
        <?php endif; ?>

        <div class="contenu">
            <?= nl2br(e($article['contenu'])) ?>
        </div>
        <?php if (estConnecte() && $_SESSION['utilisateur_id'] == $article['auteur_id']): ?>
            <div style="margin-top: 20px;">
                <a href="modifier.php?id=<?= $article['id'] ?>" style="background: #f39c12; padding: 8px 15px; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">Modifier</a>
                <form action="supprimer.php" method="POST" style="display: inline;">
                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                    <button type="submit" style="background: #e74c3c; padding: 8px 15px; color: white; border: none; border-radius: 5px; cursor: pointer;" onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                </form>
            </div>
        <?php endif; ?>
        <!-- Commentaires -->
        <hr style="margin: 30px 0;">

        <h2>Commentaires</h2>

        <?php
        // Récupérer les commentaires
        $sql = "SELECT c.*, u.prenom, u.nom 
        FROM blog_commentaires c
        INNER JOIN blog_utilisateurs u ON c.auteur_id = u.id
        WHERE c.article_id = :article_id
        ORDER BY c.date_commentaire ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':article_id' => $article_id]);
        $commentaires = $stmt->fetchAll();

        if (count($commentaires) === 0): ?>
            <p style="color: #7f8c8d;">Soyez le premier à commenter !</p>
        <?php else: ?>
            <?php foreach ($commentaires as $commentaire): ?>
                <div style="background: #f9f9f9; padding: 12px; margin-bottom: 12px; border-radius: 5px;">
                    <strong><?= e($commentaire['prenom']) ?> <?= e($commentaire['nom']) ?></strong>
                    <small style="color: #7f8c8d;"> - <?= date('d/m/Y H:i', strtotime($commentaire['date_commentaire'])) ?></small>
                    <p style="margin-top: 8px;"><?= nl2br(e($commentaire['contenu'])) ?></p>

                    <?php if (estConnecte() && $_SESSION['utilisateur_id'] == $commentaire['auteur_id']): ?>
                        <form action="supprimer_commentaire.php" method="POST" style="margin-top: 8px;">
                            <input type="hidden" name="commentaire_id" value="<?= $commentaire['id'] ?>">
                            <input type="hidden" name="article_id" value="<?= $article_id ?>">
                            <button type="submit" style="background: #e74c3c; color: white; border: none; padding: 4px 10px; border-radius: 3px; cursor: pointer; font-size: 12px;" onclick="return confirm('Supprimer ce commentaire ?')">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (estConnecte()): ?>
            <h3>Ajouter un commentaire</h3>
            <form method="POST" action="ajouter_commentaire.php" style="margin-top: 15px;">
                <input type="hidden" name="article_id" value="<?= $article_id ?>">
                <textarea name="contenu" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" placeholder="Votre commentaire..." required></textarea>
                <button type="submit" style="margin-top: 10px; background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Publier le commentaire</button>
            </form>
        <?php else: ?>
            <p><a href="connexion.php">Connectez-vous</a> pour laisser un commentaire.</p>
        <?php endif; ?>
        <a href="accueil.php" class="back">← Retour à l'accueil</a>

    </div>
</body>

</html>
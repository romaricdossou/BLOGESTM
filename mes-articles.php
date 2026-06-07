<?php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

$sql = "SELECT a.*, 
        (SELECT COUNT(*) FROM blog_commentaires WHERE article_id = a.id) as nb_commentaires
        FROM blog_articles a
        WHERE a.auteur_id = :auteur_id
        ORDER BY a.date_publication DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':auteur_id' => $_SESSION['utilisateur_id']]);
$articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes articles - Blog ESTM</title>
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
            max-width: 1000px;
            margin: 0 auto;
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

        h1 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #3498db;
            color: white;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 3px;
        }

        .modifier {
            background: #f39c12;
            color: white;
        }

        .supprimer {
            background: #e74c3c;
            color: white;
        }

        .aucun {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
        }

        .btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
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

        <h1>Mes articles</h1>

        <?php if (count($articles) === 0): ?>
            <div class="aucun">
                <p>Vous n'avez pas encore publié d'article.</p>
                <a href="publier.php" class="btn">Publier mon premier article</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Commentaires</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><a href="article.php?id=<?= $article['id'] ?>"><?= e($article['titre']) ?></a></td>
                            <td><?= date('d/m/Y', strtotime($article['date_publication'])) ?></td>
                            <td><?= $article['nb_commentaires'] ?></td>
                            <td class="actions">
                                <a href="modifier.php?id=<?= $article['id'] ?>" class="modifier">Modifier</a>
                                <form action="supprimer.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" class="supprimer" onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>

</html>
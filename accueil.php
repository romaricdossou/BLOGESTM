<?php
// blog/accueil.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

// Récupérer tous les articles avec le nombre de commentaires
$sql = "SELECT a.*, u.prenom, u.nom,
        (SELECT COUNT(*) FROM blog_commentaires WHERE article_id = a.id) as nb_commentaires
        FROM blog_articles a
        INNER JOIN blog_utilisateurs u ON a.auteur_id = u.id
        ORDER BY a.date_publication DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$articles = $stmt->fetchAll();
?>

<?php
$page_title = 'Blog ESTM - Accueil';
include 'composants/head.php';
?>

        <h1>Bienvenue sur le Blog ESTM</h1>

        <?php if (count($articles) === 0): ?>
            <div class="aucun-article">
                <p>Aucun article n'a encore été publié.</p>
                <?php if (estConnecte()): ?>
                    <a href="publier.php" class="btn">Soyez le premier à publier !</a>
                <?php else: ?>
                    <a href="connexion.php" class="btn">Connectez-vous pour publier</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="article">
                    <?php if (!empty($article['image_couverture'])): ?>
                        <img src="images/articles/<?= e($article['image_couverture']) ?>" alt="Image de couverture">
                    <?php endif; ?>

                    <h2><a href="article.php?id=<?= $article['id'] ?>"><?= e($article['titre']) ?></a></h2>

                    <div class="meta">
                        Publié par <?= e($article['prenom']) ?> <?= e($article['nom']) ?> |
                        le <?= date('d/m/Y à H:i', strtotime($article['date_publication'])) ?> |
                        💬 <?= $article['nb_commentaires'] ?> commentaire(s)
                    </div>

                    <div class="extrait">
                        <?= e(substr($article['contenu'], 0, 150)) ?>...
                    </div>

                    <a href="article.php?id=<?= $article['id'] ?>" class="btn">Lire la suite</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>

</html>
<?php
// blog/supprimer.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = (int) ($_POST['article_id'] ?? 0);

    // Vérifier que l'article appartient à l'utilisateur et récupérer son image
    $sql = "SELECT id, image_couverture FROM blog_articles WHERE id = :id AND auteur_id = :auteur_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $article_id, ':auteur_id' => $_SESSION['utilisateur_id']]);
    $article = $stmt->fetch();

    if ($article) {
        if (!empty($article['image_couverture'])) {
            supprimerImageArticle($article['image_couverture']);
        }

        // Supprimer l'article (les commentaires seront supprimés automatiquement grâce à ON DELETE CASCADE)
        $sql = "DELETE FROM blog_articles WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $article_id]);
    }
}

header('Location: accueil.php');
exit();
?>
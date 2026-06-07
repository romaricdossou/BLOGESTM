<?php
// blog/ajouter_commentaire.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = (int) ($_POST['article_id'] ?? 0);
    $contenu = trim($_POST['contenu'] ?? '');

    // Vérifier que l'article existe
    $sql = "SELECT id FROM blog_articles WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $article_id]);
    $article = $stmt->fetch();

    if ($article && !empty($contenu)) {
        $sql = "INSERT INTO blog_commentaires (article_id, auteur_id, contenu) 
                VALUES (:article_id, :auteur_id, :contenu)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':article_id' => $article_id,
            ':auteur_id' => $_SESSION['utilisateur_id'],
            ':contenu' => $contenu
        ]);
    }

    if (!$article_id) {
        header('Location: accueil.php');
    } else {
        header("Location: article.php?id=$article_id");
    }
    exit();
}
?>
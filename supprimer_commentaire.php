<?php
// blog/supprimer_commentaire.php
session_start();
require_once 'config/connexion.php';
require_once 'fonctions.php';

protegerPage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentaire_id = (int) ($_POST['commentaire_id'] ?? 0);
    $article_id = (int) ($_POST['article_id'] ?? 0);

    // Vérifier que le commentaire appartient à l'utilisateur
    $sql = "SELECT id FROM blog_commentaires WHERE id = :id AND auteur_id = :auteur_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $commentaire_id,
        ':auteur_id' => $_SESSION['utilisateur_id']
    ]);

    if ($stmt->fetch()) {
        $sql = "DELETE FROM blog_commentaires WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $commentaire_id]);
    }
}

if (!$article_id) {
    header('Location: accueil.php');
} else {
    header("Location: article.php?id=$article_id");
}
exit();
?>
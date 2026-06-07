<?php
// blog/fonctions.php

/**
 * Vérifie si l'utilisateur est connecté
 */
function estConnecte()
{
    return isset($_SESSION['utilisateur_id']);
}

/**
 * Redirige vers connexion.php si non connecté
 */
function protegerPage()
{
    if (!estConnecte()) {
        header('Location: connexion.php');
        exit();
    }
}

/**
 * Nettoie et sécurise une donnée pour l'affichage HTML
 */
function e($texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/**
 * Génère un nom unique pour une image uploadée
 */
function genererNomImage($fichier)
{
    $extension = pathinfo($fichier['name'], PATHINFO_EXTENSION);
    return uniqid() . '_' . time() . '.' . $extension;
}

/**
 * Vérifie si un fichier est une image valide
 */
function estImageValide($fichier)
{
    $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    $typeMime = mime_content_type($fichier['tmp_name']);

    return in_array($extension, $extensionsAutorisees) && strpos($typeMime, 'image/') === 0;
}

/**
 * Retourne le chemin de l'image d'article
 */
function cheminImageArticle($nomImage)
{
    return 'images/articles/' . $nomImage;
}

/**
 * Supprime un fichier d'image d'article si il existe
 */
function supprimerImageArticle($nomImage)
{
    if (empty($nomImage)) {
        return;
    }

    $chemin = cheminImageArticle($nomImage);
    if (file_exists($chemin)) {
        unlink($chemin);
    }
}
